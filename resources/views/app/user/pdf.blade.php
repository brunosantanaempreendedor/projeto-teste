<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>{{ $isGeneral ? 'Ficha Geral de Usuários' : 'Ficha de Usuário' }}</title>
    <style>
        @page {
            margin: 14mm 10mm 12mm 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 10px;
            line-height: 1.3;
        }

        .sheet {
            page-break-inside: avoid;
        }

        .sheet-break {
            page-break-after: always;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header .title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .header .subtitle {
            margin: 4px 0 0;
            font-size: 9px;
            color: #374151;
        }

        table.grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 10px;
        }

        table.grid td {
            border: 1px solid #111827;
            padding: 8px 7px;
            vertical-align: middle;
        }

        .field-label {
            display: block;
            margin-bottom: 3px;
            color: #475569;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .field-value {
            color: #111827;
            font-size: 11px;
            font-weight: 700;
            word-wrap: break-word;
        }

        .section-title {
            margin: 14px 0 6px 0;
            font-size: 11px;
            font-weight: 700;
            color: #111827;
            text-transform: uppercase;
        }

        .paragraph {
            margin: 4px 0;
            font-size: 10px;
            text-align: justify;
        }

        .paragraph strong {
            font-weight: 700;
        }

        .signature-block {
            margin-top: 20px;
        }

        .signature-line {
            border-bottom: 1px solid #111827;
            width: 100%;
            height: 18px;
        }

        .signature-note {
            margin-top: 4px;
            font-size: 9px;
            color: #475569;
        }

        .footer {
            margin-top: 18px;
            font-size: 8px;
            color: #4b5563;
            text-align: left;
        }

        .footer strong {
            color: #111827;
        }

        tr,
        td {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    @php
        $safe = fn($value) => filled($value) ? (string) $value : '—';
        $safeDate = fn($value) => filled($value) ? formatDateToView($value) : '—';
        $compact = fn($value, $limit = 90) => filled($value) ? \Illuminate\Support\Str::limit((string) $value, $limit) : '—';
    @endphp

    @foreach ($users as $user)
        @php
            $cityState = trim(($user->city ?? '') . (filled($user->state) ? '/' . $user->state : ''));
            $phone = filled($user->phone) ? $user->phone : ($user->phone_secondary ?? '—');
            $employerName = filled($user->employer) ? $user->employer : optional($user->account)->name;
            $workplace = filled($user->post) ? $user->post : ($user->department ?? ($user->allocation ?? '—'));
            $permissionLabel = (int) $user->permission === 1 ? 'Administrador' : 'Usuário';
        @endphp

        <div class="sheet">
            <div class="header">
                <div class="title">Ficha de Filiação</div>
                <div class="subtitle">Sindicato dos Vigilantes Vigias e Empregados em Empresas de Segurança de Angra dos Reis e Região</div>
            </div>

            <table class="grid">
                <tr>
                    <td style="width:18%;"><span class="field-label">Matrícula</span><span class="field-value">{{ $safe($user->registration ?? $user->uuid ?? $user->id) }}</span></td>
                    <td style="width:56%;"><span class="field-label">Nome</span><span class="field-value">{{ $safe($user->name) }}</span></td>
                    <td style="width:26%;"><span class="field-label">Telefone</span><span class="field-value">{{ $safe($phone) }}</span></td>
                </tr>
            </table>

            <table class="grid">
                <tr>
                    <td style="width:22%;"><span class="field-label">CPF</span><span class="field-value">{{ $safe($user->document) }}</span></td>
                    <td style="width:22%;"><span class="field-label">RG</span><span class="field-value">{{ $safe($user->rg) }}</span></td>
                    <td style="width:28%;"><span class="field-label">Órgão Expedidor</span><span class="field-value">{{ $safe($user->issuing_agency) }}</span></td>
                    <td style="width:28%;"><span class="field-label">Data Expedição</span><span class="field-value">{{ $safeDate($user->issue_date) }}</span></td>
                </tr>
            </table>

            <table class="grid">
                <tr>
                    <td style="width:18%;"><span class="field-label">Nascimento</span><span class="field-value">{{ $safeDate($user->birth_date) }}</span></td>
                    <td style="width:18%;"><span class="field-label">Bairro</span><span class="field-value">{{ $safe($user->district) }}</span></td>
                    <td style="width:64%;"><span class="field-label">Endereço</span><span class="field-value">{{ $compact(trim(($user->address ?? '') . (filled($user->complement) ? ' - ' . $user->complement : '') . (filled($cityState) ? ' - ' . $cityState : '')), 180) }}</span></td>
                </tr>
            </table>

            <table class="grid">
                <tr>
                    <td style="width:50%;"><span class="field-label">Empregador</span><span class="field-value">{{ $safe($employerName) }}</span></td>
                    <td style="width:50%;"><span class="field-label">Local de Trabalho</span><span class="field-value">{{ $safe($workplace) }}</span></td>
                </tr>
            </table>

            <div class="section-title">Autorização de Desconto em Folha</div>
            <p class="paragraph"><strong>Espécie:</strong> Mensalidade social em valor equivalente a 3,0% (três por cento) do piso salarial do vigilante.</p>
            <p class="paragraph"><strong>Fundamento:</strong> CLT Art. 545 e Convenção coletiva de trabalho.</p>
            <p class="paragraph"><strong>Consignatário:</strong> O Sindicato Supra. A partir de ____ / ____ / ________.</p>

            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-note">Assinatura do filiado</div>
            </div>

            <div class="footer">
                <div>{{ $printedAt->format('d/m/Y') }} - Angra dos Reis - RJ</div>
                <div><strong>{{ $safe($user->name) }}</strong> | Matrícula: {{ $safe($user->registration ?? $user->uuid ?? $user->id) }}</div>
            </div>
        </div>

        @if (!$loop->last)
            <div class="sheet-break"></div>
        @endif
    @endforeach
</body>

</html>

