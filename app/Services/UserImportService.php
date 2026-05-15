<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserImportService
{
    /**
     * Cabeçalhos no formato legado (baseado no users.csv enviado).
     *
     * @return string[]
     */
    public function legacyHeaders(): array
    {
        return [
            'id_servidor',
            'Matricula',
            'ID_vinculo',
            'Nome',
            'Cpf',
            'Danasc',
            'Endereco',
            'Comple',
            'Bairro',
            'Cidade',
            'Uf',
            'Cep',
            'Celular',
            'Funcao',
            'Nivel',
            'Lotacao',
            'Secretaria',
            'Cadastro',
            'Statuss',
            'Motivo',
            'Nivel_usu',
            'Senha',
            'vlrpar',
            'Grau_instrucao',
            'Foto',
            'Cel2',
            'Paga_fora',
            'id_log_control',
            'Nome_log_control',
            'Filia1',
            'Filia2',
            'Data_forma_curso',
            'CNV',
            'Data_cnv',
            'Data_ultima_recicla',
            'Tipo_sangue',
            'Email',
            'RG',
            'Orgao_exp',
            'Data_expedicao',
            'CTPS',
            'Titulo_eleitor',
            'Medidas',
            'Cnh',
            'Naturalidade',
            'Ufn',
        ];
    }

    /**
     * @return array{
     *  total_rows:int,
     *  imported:int,
     *  created:int,
     *  updated:int,
     *  skipped:int,
     *  errors:array<int,string>
     * }
     */
    public function import(UploadedFile $file): array
    {
        $result = [
            'total_rows' => 0,
            'imported' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        $reader = IOFactory::createReaderForFile($file->getRealPath());
        $reader->setReadDataOnly(true);

        if (method_exists($reader, 'setDelimiter')) {
            $reader->setDelimiter($this->detectDelimiter($file));
        }

        $spreadsheet = $reader->load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $highestColumn = $sheet->getHighestDataColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $highestRow = $sheet->getHighestDataRow();

        if ($highestRow < 2) {
            $result['errors'][] = 'A planilha deve conter cabeçalho e pelo menos 1 linha de dados.';
            return $result;
        }

        $headerRow = $sheet->rangeToArray(
            "A1:{$highestColumn}1",
            null,
            true,
            true,
            false
        )[0];

        $normalizedHeaders = array_map(fn($h) => $this->normalizeHeader((string) $h), $headerRow);
        $dbColumns = array_flip(Schema::getColumnListing('users'));

        for ($row = 2; $row <= $highestRow; $row++) {
            $raw = $sheet->rangeToArray(
                "A{$row}:{$highestColumn}{$row}",
                null,
                true,
                true,
                false
            )[0];

            if ($this->isRowEmpty($raw)) {
                continue;
            }

            $result['total_rows']++;

            try {
                $rowAssoc = [];
                for ($i = 0; $i < $highestColumnIndex; $i++) {
                    $key = $normalizedHeaders[$i] ?? '';
                    if ($key === '') {
                        continue;
                    }

                    $rowAssoc[$key] = $raw[$i] ?? null;
                }

                $payload = $this->mapRowToUserData($rowAssoc, $row);
                $payload['permission'] = 2;
                $payload = array_filter($payload, fn($v) => $v !== null && $v !== '');
                $payload = array_intersect_key($payload, $dbColumns);

                if (empty($payload['email']) && empty($payload['document']) && empty($payload['registration'])) {
                    $result['skipped']++;
                    $result['errors'][] = "Linha {$row}: sem identificador mínimo (email/cpf/matrícula).";
                    continue;
                }

                $user = $this->findExistingUser($payload);
                if ($user) {
                    if (empty($payload['password'])) {
                        unset($payload['password']);
                    }
                    if (isset($payload['email']) && $payload['email'] !== $user->email) {
                        $conflict = User::withTrashed()
                            ->where('email', $payload['email'])
                            ->where('id', '!=', $user->id)
                            ->exists();
                        if ($conflict) {
                            unset($payload['email']);
                        }
                    }

                    if ($user->trashed()) {
                        $user->restore();
                    }

                    $user->fill($payload);
                    $user->save();
                    $result['updated']++;
                } else {
                    $payload['name'] = $payload['name'] ?? "Usuário importado {$row}";
                    $payload['email'] = $payload['email'] ?? $this->generateFallbackEmail($payload, $row);
                    $payload['password'] = $payload['password'] ?? Str::random(16);
                    $payload['permission'] = 2;

                    User::create($payload);
                    $result['created']++;
                }
            } catch (\Throwable $e) {
                $result['skipped']++;
                $result['errors'][] = "Linha {$row}: {$e->getMessage()}";
            }
        }

        $result['imported'] = $result['created'] + $result['updated'];
        return $result;
    }

    public function downloadTemplate(string $format = 'csv'): StreamedResponse
    {
        $format = strtolower($format);
        if (!in_array($format, ['csv', 'xlsx'], true)) {
            $format = 'csv';
        }

        $headers = $this->legacyHeaders();
        $example = [
            '1',
            '0001',
            '',
            'NOME COMPLETO',
            '000.000.000-00',
            '1990-01-31',
            'Rua Exemplo',
            'Apto 10',
            'Centro',
            'Angra dos Reis',
            'RJ',
            '23900000',
            '(24) 99999-0000',
            'Vigilante',
            '1',
            'Base 01',
            'Secretaria Exemplo',
            '2026-04-27',
            'active',
            '',
            '2',
            '123456',
            '0,00',
            'Médio Completo',
            '',
            '(24) 98888-0000',
            '0',
            '',
            'EMPRESA EXEMPLO',
            'FILIACAO 1',
            'FILIACAO 2',
            '2010-12-31',
            '1234/2026',
            '2026-01-31',
            '2026-03-10',
            'A+',
            'usuario@exemplo.com',
            '123456789',
            'DETRAN',
            '2024-10-11',
            '12345',
            '123456789012',
            'Camisa G / Calca 42',
            '12345678900',
            'RIO DE JANEIRO',
            'RJ',
        ];

        if ($format === 'xlsx') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->fromArray($headers, null, 'A1');
            $sheet->fromArray($example, null, 'A2');

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer->save('php://output');
            }, 'modelo-importacao-usuarios.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return response()->streamDownload(function () use ($headers, $example) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, $headers, ';');
            fputcsv($out, $example, ';');
            fclose($out);
        }, 'modelo-importacao-usuarios.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param array<string,mixed> $row
     * @return array<string,mixed>
     */
    private function mapRowToUserData(array $row, int $rowNumber): array
    {
        $data = [
            'customer_id' => $this->value($row, ['id_servidor']),
            'registration' => $this->value($row, ['matricula', 'registration']),
            'name' => $this->value($row, ['nome', 'name']),
            'document' => $this->value($row, ['cpf', 'document']),
            'birth_date' => $this->parseDate($this->value($row, ['danasc', 'birth_date'])),
            'address' => $this->value($row, ['endereco', 'address']),
            'complement' => $this->value($row, ['comple', 'complement']),
            'district' => $this->value($row, ['bairro', 'district']),
            'city' => $this->value($row, ['cidade', 'city']),
            'state' => $this->normalizeUf($this->value($row, ['uf', 'state'])),
            'zipcode' => $this->value($row, ['cep', 'zipcode']),
            'phone' => $this->value($row, ['celular', 'phone']),
            'role' => $this->value($row, ['funcao', 'role']),
            'allocation' => $this->value($row, ['lotacao', 'allocation']),
            'department' => $this->value($row, ['secretaria', 'department']),
            'registration_date' => $this->parseDate($this->value($row, ['cadastro', 'registration_date'])),
            'status' => $this->normalizeStatus($this->value($row, ['statuss', 'status'])),
            'reason' => $this->value($row, ['motivo', 'reason']),
            'permission' => $this->normalizePermission($this->value($row, ['nivel_usu', 'permission', 'nivel'])),
            'password' => $this->normalizePassword($this->value($row, ['senha', 'password'])),
            'amount' => $this->normalizeAmount($this->value($row, ['vlrpar', 'amount'])),
            'education_level' => $this->value($row, ['grau_instrucao', 'education_level']),
            'path' => $this->value($row, ['foto', 'path']),
            'phone_secondary' => $this->value($row, ['cel2', 'phone_secondary']),
            'external_payment' => $this->normalizeBoolean($this->value($row, ['paga_fora', 'external_payment'])),
            'employer' => $this->value($row, ['nome_log_control', 'employer']),
            'affiliation_1' => $this->value($row, ['filia1', 'affiliation_1']),
            'affiliation_2' => $this->value($row, ['filia2', 'affiliation_2']),
            'course_completion_date' => $this->parseDate($this->value($row, ['data_forma_curso', 'course_completion_date'])),
            'cnv' => $this->value($row, ['cnv']),
            'cnv_date' => $this->parseDate($this->value($row, ['data_cnv', 'cnv_date'])),
            'last_recycling_date' => $this->parseDate($this->value($row, ['data_ultima_recicla', 'last_recycling_date'])),
            'blood_type' => $this->value($row, ['tipo_sangue', 'blood_type']),
            'email' => $this->normalizeEmail($this->value($row, ['email'])),
            'rg' => $this->value($row, ['rg']),
            'issuing_agency' => $this->value($row, ['orgao_exp', 'issuing_agency']),
            'issue_date' => $this->parseDate($this->value($row, ['data_expedicao', 'issue_date'])),
            'work_card' => $this->value($row, ['ctps', 'work_card']),
            'voter_registration' => $this->value($row, ['titulo_eleitor', 'voter_registration']),
            'measurements' => $this->value($row, ['medidas', 'measurements']),
            'cnh' => $this->value($row, ['cnh']),
            'birthplace' => $this->value($row, ['naturalidade', 'birthplace']),
            'birthplace_state' => $this->normalizeUf($this->value($row, ['ufn', 'birthplace_state'])),
        ];

        // Evita conflito por e-mail repetido em linhas novas sem identificador consistente.
        if (!empty($data['email'])) {
            $exists = User::withTrashed()->where('email', $data['email'])->exists();
            if ($exists) {
                $data['email'] = null;
                $data['reason'] = trim(($data['reason'] ?? '') . " | Import linha {$rowNumber}: e-mail já existente");
            }
        }

        return $data;
    }

    /**
     * @param array<string,mixed> $payload
     */
    private function findExistingUser(array $payload): ?User
    {
        if (!empty($payload['email'])) {
            $user = User::withTrashed()->where('email', $payload['email'])->first();
            if ($user) {
                return $user;
            }
        }

        if (!empty($payload['document'])) {
            $user = User::withTrashed()->where('document', $payload['document'])->first();
            if ($user) {
                return $user;
            }
        }

        if (!empty($payload['registration'])) {
            $user = User::withTrashed()->where('registration', $payload['registration'])->first();
            if ($user) {
                return $user;
            }
        }

        return null;
    }

    /**
     * @param array<string,mixed> $row
     * @param string[] $keys
     */
    private function value(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (!array_key_exists($key, $row)) {
                continue;
            }

            $value = $row[$key];
            if ($value === null) {
                continue;
            }

            if (is_numeric($value) && !is_string($value)) {
                return (string) $value;
            }

            $text = trim($this->normalizeText((string) $value));
            if ($text === '') {
                continue;
            }

            return $text;
        }

        return null;
    }

    private function normalizeHeader(string $header): string
    {
        $header = $this->normalizeText($header);
        $header = Str::of($header)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', '_')->trim('_')->toString();
        return $header;
    }

    private function normalizeText(string $value): string
    {
        if ($value === '') {
            return '';
        }

        return mb_convert_encoding($value, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
    }

    private function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        $value = trim($this->normalizeText((string) $value));
        if ($value === '') {
            return null;
        }

        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'];
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date instanceof \DateTime) {
                return $date->format('Y-m-d');
            }
        }

        try {
            $timestamp = strtotime($value);
            if ($timestamp === false) {
                return null;
            }

            return date('Y-m-d', $timestamp);
        } catch (\Throwable) {
            return null;
        }
    }

    private function normalizeBoolean(?string $value): ?bool
    {
        if ($value === null) {
            return null;
        }

        $value = Str::of($value)->ascii()->lower()->trim()->toString();
        if (in_array($value, ['1', 'sim', 's', 'true', 'yes'], true)) {
            return true;
        }

        if (in_array($value, ['0', 'nao', 'n', 'false', 'no'], true)) {
            return false;
        }

        return null;
    }

    private function normalizePermission(?string $value): ?int
    {
        if ($value === null) {
            return null;
        }

        $value = Str::of($value)->ascii()->lower()->trim()->toString();
        if (in_array($value, ['1', 'admin', 'administrador'], true)) {
            return 1;
        }

        if (in_array($value, ['2', 'usuario', 'user'], true)) {
            return 2;
        }

        return 2;
    }

    private function normalizeStatus(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $clean = Str::of($value)->ascii()->lower()->trim()->toString();
        return match ($clean) {
            'ativo', 'active', 'filiado' => 'active',
            'inativo', 'inactive' => 'inactive',
            'pendente', 'pending' => 'pending',
            default => $clean,
        };
    }

    private function normalizeAmount(?string $value): ?float
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $clean = preg_replace('/[^0-9,.-]/', '', $value) ?? '';
        if ($clean === '') {
            return null;
        }

        $hasComma = str_contains($clean, ',');
        $hasDot = str_contains($clean, '.');

        if ($hasComma && $hasDot) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif ($hasComma) {
            $clean = str_replace(',', '.', $clean);
        }

        if ($clean === '' || !is_numeric($clean)) {
            return null;
        }

        return (float) $clean;
    }

    private function normalizeEmail(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $email = strtolower(trim($value));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        return $email;
    }

    private function normalizeUf(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $uf = strtoupper(substr(trim($value), 0, 2));
        return $uf !== '' ? $uf : null;
    }

    /**
     * @param array<int,mixed> $row
     */
    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $item) {
            if ($item !== null && trim((string) $item) !== '') {
                return false;
            }
        }

        return true;
    }

    private function generateFallbackEmail(array $payload, int $row): string
    {
        $base = $payload['document'] ?? $payload['registration'] ?? 'linha-' . $row;
        $base = Str::of((string) $base)->ascii()->replaceMatches('/[^a-zA-Z0-9]+/', '')->lower()->toString();
        if ($base === '') {
            $base = 'usuario' . $row;
        }

        $candidate = "{$base}@import.local";
        $counter = 1;
        while (User::withTrashed()->where('email', $candidate)->exists()) {
            $counter++;
            $candidate = "{$base}{$counter}@import.local";
        }

        return $candidate;
    }

    private function detectDelimiter(UploadedFile $file): string
    {
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return ';';
        }

        $firstLine = fgets($handle) ?: '';
        fclose($handle);

        $semicolon = substr_count($firstLine, ';');
        $comma = substr_count($firstLine, ',');
        return $semicolon >= $comma ? ';' : ',';
    }

    private function normalizePassword(?string $password): ?string
    {
        if ($password === null || trim($password) === '') {
            return null;
        }

        // Se já estiver em hash válido, mantém; caso contrário, criptografa no padrão Laravel.
        if (!Hash::needsRehash($password)) {
            return $password;
        }

        return Hash::make($password);
    }
}
