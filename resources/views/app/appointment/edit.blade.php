@extends('layouts.app')
@section('title', 'Editar Agendamento')

@section('content')
    <section class="content-header">
        <h1>Editar Agendamento <small>Alterar registro</small></h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('appointment.index') }}">Agendamentos</a></li>
            <li class="active">Editar</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Dados do agendamento</h3></div>

            <form method="POST" action="{{ route('appointment.update', $data->uuid) }}">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Usuário profissional *</label>
                            <input type="text" id="professional-filter" class="form-control" placeholder="Buscar profissional por nome" style="margin-bottom: 8px;">
                            <select name="user_profissional_id" id="user_profissional_id" class="form-control" required>
                                <option value="">Selecione</option>
                                @foreach($professionals as $u)
                                    <option value="{{ $u->uuid }}" {{ old('user_profissional_id', $data->user_profissional_id) === $u->uuid ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Usuário solicitado *</label>
                            <select name="user_requested_id" class="form-control" required>
                                <option value="">Selecione</option>
                                @foreach($requestedUsers as $u)
                                    <option value="{{ $u->uuid }}" {{ old('user_requested_id', $data->user_requested_id) === $u->uuid ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 12px;">
                        <div class="col-md-6">
                            <label>Data *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $data->date) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Hora *</label>
                            <input type="time" name="time" class="form-control" value="{{ old('time', \Illuminate\Support\Carbon::parse($data->time)->format('H:i')) }}" required>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 12px;">
                        <div class="col-md-12">
                            <label>Falar com</label>
                            <div>
                                @php($talkToOptions = ['Presidente', 'Diretoria', 'Advogado', 'Homologação', 'Secretária'])
                                @foreach($talkToOptions as $option)
                                    <label style="margin-right: 16px; font-weight: normal;">
                                        <input type="checkbox" name="reason" value="{{ $option }}" {{ old('reason', $data->reason) === $option ? 'checked' : '' }}>
                                        {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Salvar alterações</button>
                    <a href="{{ route('appointment.index') }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
    <script>
        (function () {
            const checks = document.querySelectorAll('input[type="checkbox"][name="reason"]');
            checks.forEach(function (item) {
                item.addEventListener('change', function () {
                    if (!item.checked) return;
                    checks.forEach(function (other) {
                        if (other !== item) other.checked = false;
                    });
                });
            });

            const filterInput = document.getElementById('professional-filter');
            const professionalSelect = document.getElementById('user_profissional_id');
            if (filterInput && professionalSelect) {
                filterInput.addEventListener('input', function () {
                    const term = filterInput.value.toLowerCase().trim();
                    Array.from(professionalSelect.options).forEach(function (option, index) {
                        if (index === 0) return;
                        const matches = option.text.toLowerCase().includes(term);
                        option.hidden = !matches;
                    });
                });
            }
        })();
    </script>
@endsection
