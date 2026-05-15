<?php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function getTypeMap(): array
    {
        return [
            'birthdays' => [
                'label' => 'Profissionais por aniversários',
                'date_field' => 'birth_date',
                'date_label' => 'Data de aniversário',
            ],
            'cnv' => [
                'label' => 'Profissionais por validade de CNV',
                'date_field' => 'cnv_date',
                'date_label' => 'Validade CNV',
            ],
            'course' => [
                'label' => 'Profissionais por validade de curso de formação',
                'date_field' => 'course_completion_date',
                'date_label' => 'Validade curso de formação',
            ],
            'recycling' => [
                'label' => 'Profissionais por validade de reciclagem',
                'date_field' => 'last_recycling_date',
                'date_label' => 'Validade reciclagem',
            ],
        ];
    }

    private function buildData(Request $request): array
    {
        $types = $this->getTypeMap();
        $type = $request->query('type', 'birthdays');
        if (!isset($types[$type])) {
            $type = 'birthdays';
        }

        $month = (int) ($request->query('month', now()->month));
        $month = ($month >= 1 && $month <= 12) ? $month : now()->month;
        $field = $types[$type]['date_field'];

        $query = User::query()->where('permission', 2);
        if ($type === 'birthdays') {
            $query->whereMonth('birth_date', $month);
        } else {
            $query->whereNotNull($field);
        }
        $data = $query->orderBy('name')->get();

        $status = [
            'expired' => 0,
            'due_30' => 0,
            'valid' => 0,
            'without_date' => 0,
        ];

        foreach ($data as $user) {
            $dateValue = $user->{$field};
            if (empty($dateValue)) {
                $status['without_date']++;
                continue;
            }

            if ($type === 'birthdays') {
                $status['valid']++;
                continue;
            }

            $diff = now()->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($dateValue)->startOfDay(), false);
            if ($diff < 0) {
                $status['expired']++;
            } elseif ($diff <= 30) {
                $status['due_30']++;
            } else {
                $status['valid']++;
            }
        }

        return [
            'data' => $data,
            'month' => $month,
            'type' => $type,
            'types' => $types,
            'status' => $status,
            'field' => $field,
        ];
    }

    public function index(Request $request)
    {
        $payload = $this->buildData($request);
        return view('app.report.birthdays', $payload);
    }

    public function pdf(Request $request)
    {
        $payload = $this->buildData($request);
        $payload['printedAt'] = now();
        $payload['generatedAt'] = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('app.report.birthdays-pdf', $payload)->setPaper('a4', 'portrait');

        return $pdf->download('relatorio-' . $payload['type'] . '-' . now()->format('Ymd-His') . '.pdf');
    }

    public function spreadsheet(Request $request)
    {
        $payload = $this->buildData($request);

        $fileName = 'relatorio-' . $payload['type'] . '-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        return response()->stream(function () use ($payload) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nome', $payload['types'][$payload['type']]['date_label'], 'Validade CNV', 'Validade curso de formação', 'Validade reciclagem'], ';');
            foreach ($payload['data'] as $user) {
                fputcsv($out, [
                    $user->name,
                    !empty($user->{$payload['field']}) ? formatDateToView($user->{$payload['field']}) : '',
                    !empty($user->cnv_date) ? formatDateToView($user->cnv_date) : '',
                    !empty($user->course_completion_date) ? formatDateToView($user->course_completion_date) : '',
                    !empty($user->last_recycling_date) ? formatDateToView($user->last_recycling_date) : '',
                ], ';');
            }
            fclose($out);
        }, 200, $headers);
    }

    public function birthdays(Request $request)
    {
        $request->merge(['type' => 'birthdays']);
        return $this->index($request);
    }

    public function birthdaysPdf(Request $request)
    {
        $request->merge(['type' => 'birthdays']);
        return $this->pdf($request);
    }
}
