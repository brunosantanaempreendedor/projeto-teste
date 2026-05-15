@extends('layouts.app')
@section('title', 'Relatórios')

@section('content')
    @php
        $meses = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho',
            7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];
    @endphp

    <section class="content-header">
        <h1>Relatórios <small>Profissionais</small></h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li class="active">Relatório</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Filtro</h3>
            </div>
            <div class="box-body">
                <form method="GET" action="{{ route('report.index') }}">
                    <div class="row">
                        <div class="col-md-5">
                            <label>Tipo de relatório</label>
                            <select class="form-control" name="type">
                                @foreach($types as $key => $item)
                                    <option value="{{ $key }}" {{ $type === $key ? 'selected' : '' }}>{{ $item['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Mês</label>
                            <select class="form-control" name="month">
                                @foreach($meses as $numero => $nome)
                                    <option value="{{ $numero }}" {{ (int) $month === $numero ? 'selected' : '' }}>{{ $nome }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 12px;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filtrar</button>
                        <a class="btn btn-default" href="{{ route('report.pdf', ['type' => $type, 'month' => $month]) }}" target="_blank">
                            <i class="fa fa-file-pdf-o"></i> Gerar PDF
                        </a>
                        <a class="btn btn-success" href="{{ route('report.spreadsheet', ['type' => $type, 'month' => $month]) }}">
                            <i class="fa fa-file-excel-o"></i> Planilha
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="small-box bg-red">
                    <div class="inner"><h3>{{ $status['expired'] }}</h3><p>Vencidos</p></div>
                    <div class="icon"><i class="fa fa-warning"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-yellow">
                    <div class="inner"><h3>{{ $status['due_30'] }}</h3><p>Vencem em 30 dias</p></div>
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-green">
                    <div class="inner"><h3>{{ $status['valid'] }}</h3><p>Válidos</p></div>
                    <div class="icon"><i class="fa fa-check"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-aqua">
                    <div class="inner"><h3>{{ $status['without_date'] }}</h3><p>Sem data</p></div>
                    <div class="icon"><i class="fa fa-question"></i></div>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Listagem - {{ $types[$type]['label'] }} ({{ $meses[(int) $month] ?? 'Mês' }})</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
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
                                <td colspan="5" class="text-center">Nenhum profissional encontrado para o filtro selecionado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
