@extends('layouts.app')
@section('title', 'Início')

@section('content')
    <section class="content-header">
        <h1>Início <small>Sua jornada</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-6">
                <div class="small-box" style="background:#f7f8fa; border:1px solid #eceff3;">
                    <div class="inner">
                        <h3>{{ $yearsAsMember }} anos</h3>
                        <p>DE SÓCIO</p>
                    </div>
                    <div class="icon"><i class="fa fa-users"></i></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="small-box" style="background:#f7f8fa; border:1px solid #eceff3;">
                    <div class="inner">
                        <h3>{{ $yearsInProfession }} anos</h3>
                        <p>NA PROFISSÃO</p>
                    </div>
                    <div class="icon"><i class="fa fa-briefcase"></i></div>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Validade CNV</h3>
            </div>
            <div class="box-body">
                <p><strong>Data:</strong> {{ $cnvDate ? $cnvDate->format('d/m/Y') : 'Não informada' }}</p>
                <p><strong>Status:</strong> {{ $cnvStatus ?? 'Não disponível' }}</p>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Novo Agendamento</h3>
            </div>

            <form method="POST" action="{{ route('member.appointment.store') }}">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Usuário profissional</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label>Usuário solicitado *</label>
                            <select name="user_requested_id" class="form-control" required>
                                <option value="">Selecione</option>
                                @foreach($requestedUsers as $u)
                                    <option value="{{ $u->uuid }}" {{ old('user_requested_id') === $u->uuid ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top:12px;">
                        <div class="col-md-6">
                            <label>Data *</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Hora *</label>
                            <input type="time" name="time" class="form-control" value="{{ old('time') }}" required>
                        </div>
                    </div>

                    <div class="row" style="margin-top:12px;">
                        <div class="col-md-12">
                            <label>Falar com</label>
                            <div>
                                @php($talkToOptions = ['Presidente', 'Diretoria', 'Advogado', 'Homologação', 'Secretária'])
                                @foreach($talkToOptions as $option)
                                    <label style="margin-right: 16px; font-weight: normal;">
                                        <input type="checkbox" name="reason" value="{{ $option }}" {{ old('reason') === $option ? 'checked' : '' }}>
                                        {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Salvar agendamento</button>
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
        })();
    </script>
@endsection
