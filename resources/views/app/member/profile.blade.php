@extends('layouts.app')
@section('title', 'Perfil')

@section('content')
    <section class="content-header">
        <h1>Perfil <small>Editar meus dados</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Meu perfil</h3></div>

                    <form method="POST" action="{{ route('member.profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6"><label>Nome *</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                                <div class="col-md-6"><label>E-mail *</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
                            </div>

                            <div class="row" style="margin-top:12px;">
                                <div class="col-md-6"><label>Telefone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                                <div class="col-md-6"><label>Documento</label><input type="text" name="document" class="form-control" value="{{ old('document', $user->document) }}"></div>
                            </div>

                            <div class="row" style="margin-top:12px;">
                                <div class="col-md-4"><label>Data Nascimento</label><input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $user->birth_date) }}"></div>
                                <div class="col-md-4"><label>Data Sócio</label><input type="date" name="registration_date" class="form-control" value="{{ old('registration_date', $user->registration_date) }}"></div>
                                <div class="col-md-4"><label>Data Profissão</label><input type="date" name="post_date" class="form-control" value="{{ old('post_date', $user->post_date) }}"></div>
                            </div>

                            <div class="row" style="margin-top:12px;">
                                <div class="col-md-4"><label>Validade CNV</label><input type="date" name="cnv_date" class="form-control" value="{{ old('cnv_date', $user->cnv_date) }}"></div>
                                <div class="col-md-4"><label>Validade Formação</label><input type="date" name="course_completion_date" class="form-control" value="{{ old('course_completion_date', $user->course_completion_date) }}"></div>
                                <div class="col-md-4"><label>Validade Reciclagem</label><input type="date" name="last_recycling_date" class="form-control" value="{{ old('last_recycling_date', $user->last_recycling_date) }}"></div>
                            </div>

                            <hr>
                            <div class="row">
                                <div class="col-md-6"><label>Nova senha</label><input type="password" name="password" class="form-control"></div>
                                <div class="col-md-6"><label>Confirmar nova senha</label><input type="password" name="password_confirmation" class="form-control"></div>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
