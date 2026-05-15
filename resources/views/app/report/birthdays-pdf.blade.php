<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Relatórios de Profissionais</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 6px; }
        .meta { margin-bottom: 15px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f3f3f3; }
    </style>
</head>

<body>
    @php
        $meses = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho',
            7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];
    @endphp

    <h1>{{ $types[$type]['label'] }}</h1>
    <div class="meta">
        Mês: {{ $meses[(int) $month] ?? 'Mês não informado' }}<br>
        Registros: {{ $data->count() }}<br>
        Gerado em: {{ $printedAt->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>{{ $types[$type]['date_label'] }}</th>
                <th>Validade CNV</th>
                <th>Validade curso de formação</th>
                <th>Validade de reciclagem</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ !empty($user->{$field}) ? formatDateToView($user->{$field}) : '—' }}</td>
                    <td>{{ !empty($user->cnv_date) ? formatDateToView($user->cnv_date) : '—' }}</td>
                    <td>{{ !empty($user->course_completion_date) ? formatDateToView($user->course_completion_date) : '—' }}</td>
                    <td>{{ !empty($user->last_recycling_date) ? formatDateToView($user->last_recycling_date) : '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum usuário encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
