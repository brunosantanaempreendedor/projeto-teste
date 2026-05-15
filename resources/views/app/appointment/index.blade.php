@extends('layouts.app')
@section('title', 'Agendamentos')

@section('content')
    <section class="content-header">
        <h1>Agendamentos <small>Listagem e filtros</small></h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li class="active">Agendamentos</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Filtros</h3>
            </div>
            <div class="box-body">
                <form method="GET" action="{{ route('appointment.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Usuário profissional</label>
                            <select name="user_profissional_id" class="form-control">
                                <option value="">Todos</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->uuid }}" {{ ($filters['user_profissional_id'] ?? '') === $u->uuid ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Usuário solicitado</label>
                            <select name="user_requested_id" class="form-control">
                                <option value="">Todos</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->uuid }}" {{ ($filters['user_requested_id'] ?? '') === $u->uuid ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Solicitante</label>
                            <select name="user_request_id" class="form-control">
                                <option value="">Todos</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->uuid }}" {{ ($filters['user_request_id'] ?? '') === $u->uuid ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 12px;">
                        <div class="col-md-3">
                            <label>Data inicial</label>
                            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                        </div>
                        <div class="col-md-3">
                            <label>Data final</label>
                            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
                        </div>
                    </div>

                    <div style="margin-top: 12px;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filtrar</button>
                        <a href="{{ route('appointment.index') }}" class="btn btn-default"><i class="fa fa-eraser"></i> Limpar</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Lista de agendamentos</h3>
                <div class="box-tools pull-right">
                    <a href="{{ route('appointment.create') }}" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Novo Agendamento</a>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Profissional</th>
                            <th>Solicitado</th>
                            <th>Solicitante</th>
                            <th>Falar com</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th style="width: 150px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $item->professional->name ?? '—' }}</td>
                                <td>{{ $item->requested->name ?? '—' }}</td>
                                <td>{{ $item->requester->name ?? '—' }}</td>
                                <td>{{ $item->reason ?? '—' }}</td>
                                <td>{{ !empty($item->date) ? formatDateToView($item->date) : '—' }}</td>
                                <td>{{ !empty($item->time) ? formatHourMinuteToView($item->time) : '—' }}</td>
                                <td>
                                    <a href="{{ route('appointment.edit', $item->uuid) }}" class="btn btn-xs btn-primary"><i class="fa fa-edit"></i></a>

                                    <form action="{{ route('appointment.delete', $item->uuid) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Deseja excluir este agendamento?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Nenhum agendamento encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
