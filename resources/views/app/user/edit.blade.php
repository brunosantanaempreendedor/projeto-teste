@extends('layouts.app')
@section('title', 'Editar Usuário')

@push('styles')
    <style>
        .user-edit-page .box {
            border-top: 3px solid #3c8dbc;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .user-edit-page .box-header.with-border {
            border-bottom: 1px solid #f0f0f0;
        }

        .user-edit-page .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-edit-page .section-subtitle {
            font-size: 12px;
            color: #8a8f98;
            margin-top: 4px;
        }

        .user-edit-page .group-box {
            background: #fff;
            border: 1px solid #eef1f5;
            border-radius: 8px;
            padding: 18px 15px 5px 15px;
            margin-bottom: 18px;
        }

        .user-edit-page .group-box.group-highlight {
            background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        }

        .user-edit-page .group-header {
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e5e7eb;
        }

        .user-edit-page .group-header h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #2c3e50;
        }

        .user-edit-page .group-header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #8a8f98;
        }

        .user-edit-page .form-group label {
            font-weight: 600;
            color: #374151;
        }

        .user-edit-page .form-control {
            border-radius: 6px;
            box-shadow: none;
            border-color: #d9e2ec;
        }

        .user-edit-page .form-control:focus {
            border-color: #3c8dbc;
            box-shadow: 0 0 0 2px rgba(60, 141, 188, .08);
        }

        .user-edit-page .help-block.text-danger,
        .user-edit-page .text-danger {
            font-size: 12px;
        }

        .user-edit-page .avatar-card {
            background: #f8fafc;
            border: 1px solid #e8edf3;
            border-radius: 10px;
            padding: 15px;
        }

        .user-edit-page .avatar-preview,
        .user-edit-page .avatar-current {
            width: 160px;
            height: 160px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .user-edit-page .mini-info {
            background: #f9fafb;
            border: 1px solid #eceff3;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 15px;
        }

        .user-edit-page .mini-info strong {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .user-edit-page .mini-info span {
            font-size: 14px;
            color: #111827;
        }

        .user-edit-page .box-footer {
            background: #fcfcfd;
            border-top: 1px solid #edf1f5;
            padding: 16px;
        }

        .user-edit-page .btn-lg-action {
            min-width: 140px;
        }

        .user-edit-page .btn-file {
            position: relative;
            overflow: hidden;
        }

        .user-edit-page .btn-file input[type=file] {
            position: absolute;
            top: 0;
            right: 0;
            min-width: 100%;
            min-height: 100%;
            font-size: 100px;
            text-align: right;
            opacity: 0;
            outline: none;
            background: white;
            cursor: pointer;
            display: block;
        }

        .user-edit-page .badge-soft {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #eef6fb;
            color: #2f6f95;
        }

        .user-edit-page .divider-space {
            height: 5px;
        }
    </style>
@endpush

@section('content')
    @php
        $permission = old('permission', (string) ($data->permission ?? '2'));

        $currentPhoto = $data->path ?? null;

        $statusValue = old('status', $data->status ?? null);

        $statusClass = 'default';
        if ($statusValue === 'active') {
            $statusClass = 'success';
        } elseif ($statusValue === 'inactive') {
            $statusClass = 'danger';
        } elseif ($statusValue === 'pending') {
            $statusClass = 'warning';
        }
    @endphp

    <section class="content-header">
        <h1>
            Editar Usuário <small>Alterar registro</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('registration.user.index') }}">Usuários</a></li>
            <li class="active">Editar</li>
        </ol>
    </section>

    <section class="content user-edit-page">
        <form method="POST" action="{{ route('registration.user.update', $data->uuid ?? $data->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Coluna esquerda --}}
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-user"></i> Dados do Usuário
                            </h3>
                            <div class="section-subtitle">
                                Atualize as informações pessoais, profissionais, documentos e contato.
                            </div>
                        </div>

                        <div class="box-body">
                            {{-- Dados principais --}}
                            <div class="group-box group-highlight">
                                <div class="group-header">
                                    <h4><i class="fa fa-id-card-o"></i> Informações principais</h4>
                                    <p>Dados básicos de identificação e acesso do usuário.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Nome completo *</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                value="{{ old('name', $data->name) }}" required maxlength="255"
                                                autocomplete="off">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">E-mail *</label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                value="{{ old('email', $data->email) }}" required maxlength="255"
                                                autocomplete="off">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="document">CPF</label>
                                            <input type="text" name="document" id="document" class="form-control"
                                                value="{{ old('document', $data->document) }}" maxlength="20"
                                                autocomplete="off">
                                            @error('document')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="rg">RG</label>
                                            <input type="text" name="rg" id="rg" class="form-control"
                                                value="{{ old('rg', $data->rg) }}" maxlength="30" autocomplete="off">
                                            @error('rg')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="permission">Permissão *</label>
                                            <select name="permission" id="permission" class="form-control" required>
                                                <option value="">Selecione</option>
                                                <option value="1" {{ $permission === '1' ? 'selected' : '' }}>
                                                    Administrador
                                                </option>
                                                <option value="2" {{ $permission === '2' ? 'selected' : '' }}>
                                                    Usuário
                                                </option>
                                            </select>
                                            @error('permission')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Dados pessoais --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-heartbeat"></i> Dados pessoais</h4>
                                    <p>Informações pessoais e complementares do usuário.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="birth_date">Data de nascimento</label>
                                            <input type="date" name="birth_date" id="birth_date" class="form-control"
                                                value="{{ old('birth_date', $data->birth_date) }}">
                                            @error('birth_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="birthplace">Naturalidade</label>
                                            <input type="text" name="birthplace" id="birthplace" class="form-control"
                                                value="{{ old('birthplace', $data->birthplace) }}" maxlength="255">
                                            @error('birthplace')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="birthplace_state">UF da naturalidade</label>
                                            <select name="birthplace_state" id="birthplace_state" class="form-control">
                                                <option value="">Selecione</option>
                                                @foreach (['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'] as $sigla)
                                                    <option value="{{ $sigla }}"
                                                        {{ old('birthplace_state', $data->birthplace_state) == $sigla ? 'selected' : '' }}>
                                                        {{ $sigla }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('birthplace_state')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="blood_type">Tipo sanguíneo</label>
                                            <input type="text" name="blood_type" id="blood_type" class="form-control"
                                                value="{{ old('blood_type', $data->blood_type) }}" maxlength="20">
                                            @error('blood_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="education_level">Grau de instrução</label>
                                            <input type="text" name="education_level" id="education_level"
                                                class="form-control"
                                                value="{{ old('education_level', $data->education_level) }}"
                                                maxlength="255">
                                            @error('education_level')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Contato --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-phone"></i> Contato</h4>
                                    <p>Informações para comunicação com o usuário.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">Telefone principal</label>
                                            <input type="text" name="phone" id="phone" class="form-control"
                                                value="{{ old('phone', $data->phone) }}" maxlength="20">
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone_secondary">Telefone secundário</label>
                                            <input type="text" name="phone_secondary" id="phone_secondary"
                                                class="form-control"
                                                value="{{ old('phone_secondary', $data->phone_secondary) }}"
                                                maxlength="20">
                                            @error('phone_secondary')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Endereço --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-map-marker"></i> Endereço</h4>
                                    <p>Dados de localização com busca automática por CEP.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="zipcode">CEP</label>
                                            <div class="input-group">
                                                <input type="text" name="zipcode" id="zipcode" class="form-control"
                                                    value="{{ old('zipcode', $data->zipcode) }}" maxlength="9"
                                                    placeholder="00000-000" autocomplete="off">
                                                <span class="input-group-btn">
                                                    <button type="button" id="btn-cep" class="btn btn-default"
                                                        title="Buscar CEP">
                                                        <i class="fa fa-search"></i>
                                                        <span id="cep-loading" class="fa fa-spinner fa-spin"
                                                            style="display:none"></span>
                                                    </button>
                                                </span>
                                            </div>
                                            @error('zipcode')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small id="zipcode_help" class="text-muted">Digite o CEP e clique em buscar
                                                para preencher automaticamente.</small>
                                            <div id="zipcode_error" class="help-block text-danger" style="display:none">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="address">Endereço</label>
                                            <input type="text" name="address" id="address" class="form-control"
                                                value="{{ old('address', $data->address) }}" maxlength="255">
                                            @error('address')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="number">Número</label>
                                            <input type="text" name="number" id="number" class="form-control"
                                                value="{{ old('number', $data->number) }}" maxlength="20">
                                            @error('number')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="complement">Complemento</label>
                                            <input type="text" name="complement" id="complement" class="form-control"
                                                value="{{ old('complement', $data->complement) }}" maxlength="255">
                                            @error('complement')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="district">Bairro</label>
                                            <input type="text" name="district" id="district" class="form-control"
                                                value="{{ old('district', $data->district) }}" maxlength="255">
                                            @error('district')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="city">Cidade</label>
                                            <input type="text" name="city" id="city" class="form-control"
                                                value="{{ old('city', $data->city) }}" maxlength="255">
                                            @error('city')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="state">UF</label>
                                            <select name="state" id="state" class="form-control">
                                                <option value="">--</option>
                                                @foreach (['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'] as $sigla)
                                                    <option value="{{ $sigla }}"
                                                        {{ old('state', $data->state) == $sigla ? 'selected' : '' }}>
                                                        {{ $sigla }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('state')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Profissional --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-briefcase"></i> Dados profissionais</h4>
                                    <p>Campos de cadastro funcional e situação do usuário.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="registration">Matrícula</label>
                                            <input type="text" name="registration" id="registration"
                                                class="form-control"
                                                value="{{ old('registration', $data->registration) }}" maxlength="255">
                                            @error('registration')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="role">Função / Cargo</label>
                                            <input type="text" name="role" id="role" class="form-control"
                                                value="{{ old('role', $data->role) }}" maxlength="255">
                                            @error('role')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="allocation">Lotação</label>
                                            <input type="text" name="allocation" id="allocation" class="form-control"
                                                value="{{ old('allocation', $data->allocation) }}" maxlength="255">
                                            @error('allocation')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="department">Departamento / Secretaria</label>
                                            <input type="text" name="department" id="department" class="form-control"
                                                value="{{ old('department', $data->department) }}" maxlength="255">
                                            @error('department')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="employer">Empregador</label>
                                            <input type="text" name="employer" id="employer" class="form-control"
                                                value="{{ old('employer', $data->employer) }}" maxlength="255">
                                            @error('employer')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="post">Posto</label>
                                            <input type="text" name="post" id="post" class="form-control"
                                                value="{{ old('post', $data->post) }}" maxlength="255">
                                            @error('post')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="post_date">Data do posto</label>
                                            <input type="date" name="post_date" id="post_date" class="form-control"
                                                value="{{ old('post_date', $data->post_date) }}">
                                            @error('post_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="registration_date">Data de cadastro</label>
                                            <input type="date" name="registration_date" id="registration_date"
                                                class="form-control"
                                                value="{{ old('registration_date', $data->registration_date) }}">
                                            @error('registration_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">Selecione</option>
                                                <option value="active"
                                                    {{ old('status', $data->status) === 'active' ? 'selected' : '' }}>
                                                    Ativo
                                                </option>
                                                <option value="inactive"
                                                    {{ old('status', $data->status) === 'inactive' ? 'selected' : '' }}>
                                                    Inativo
                                                </option>
                                                <option value="pending"
                                                    {{ old('status', $data->status) === 'pending' ? 'selected' : '' }}>
                                                    Pendente
                                                </option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="amount">Valor</label>
                                            <input type="text" name="amount" id="amount" class="form-control"
                                                value="{{ old('amount', $data->amount) }}">
                                            @error('amount')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="external_payment">Pagamento externo</label>
                                            <select name="external_payment" id="external_payment" class="form-control">
                                                <option value="0"
                                                    {{ (string) old('external_payment', $data->external_payment) === '0' ? 'selected' : '' }}>
                                                    Não
                                                </option>
                                                <option value="1"
                                                    {{ (string) old('external_payment', $data->external_payment) === '1' ? 'selected' : '' }}>
                                                    Sim
                                                </option>
                                            </select>
                                            @error('external_payment')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label for="reason">Motivo / Observação</label>
                                            <textarea name="reason" id="reason" rows="3" class="form-control">{{ old('reason', $data->reason) }}</textarea>
                                            @error('reason')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Documentos --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-folder-open-o"></i> Documentos e habilitações</h4>
                                    <p>Informações de CNH, CNV e demais documentos oficiais.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="cnh">CNH</label>
                                            <input type="text" name="cnh" id="cnh" class="form-control"
                                                value="{{ old('cnh', $data->cnh) }}" maxlength="255">
                                            @error('cnh')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="cnv">CNV</label>
                                            <input type="text" name="cnv" id="cnv" class="form-control"
                                                value="{{ old('cnv', $data->cnv) }}" maxlength="255">
                                            @error('cnv')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="cnv_date">Data da CNV</label>
                                            <input type="date" name="cnv_date" id="cnv_date" class="form-control"
                                                value="{{ old('cnv_date', $data->cnv_date) }}">
                                            @error('cnv_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="last_recycling_date">Última reciclagem</label>
                                            <input type="date" name="last_recycling_date" id="last_recycling_date"
                                                class="form-control"
                                                value="{{ old('last_recycling_date', $data->last_recycling_date) }}">
                                            @error('last_recycling_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="work_card">CTPS</label>
                                            <input type="text" name="work_card" id="work_card" class="form-control"
                                                value="{{ old('work_card', $data->work_card) }}" maxlength="255">
                                            @error('work_card')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="voter_registration">Título de eleitor</label>
                                            <input type="text" name="voter_registration" id="voter_registration"
                                                class="form-control"
                                                value="{{ old('voter_registration', $data->voter_registration) }}"
                                                maxlength="255">
                                            @error('voter_registration')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="issuing_agency">Órgão expedidor</label>
                                            <input type="text" name="issuing_agency" id="issuing_agency"
                                                class="form-control"
                                                value="{{ old('issuing_agency', $data->issuing_agency) }}"
                                                maxlength="255">
                                            @error('issuing_agency')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="issue_date">Data de expedição</label>
                                            <input type="date" name="issue_date" id="issue_date" class="form-control"
                                                value="{{ old('issue_date', $data->issue_date) }}">
                                            @error('issue_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Dados complementares --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-plus-circle"></i> Dados complementares</h4>
                                    <p>Informações adicionais e familiares.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="affiliation_1">Filiação 1</label>
                                            <input type="text" name="affiliation_1" id="affiliation_1"
                                                class="form-control"
                                                value="{{ old('affiliation_1', $data->affiliation_1) }}" maxlength="255">
                                            @error('affiliation_1')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="affiliation_2">Filiação 2</label>
                                            <input type="text" name="affiliation_2" id="affiliation_2"
                                                class="form-control"
                                                value="{{ old('affiliation_2', $data->affiliation_2) }}" maxlength="255">
                                            @error('affiliation_2')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="course_completion_date">Data de formação</label>
                                            <input type="date" name="course_completion_date"
                                                id="course_completion_date" class="form-control"
                                                value="{{ old('course_completion_date', $data->course_completion_date) }}">
                                            @error('course_completion_date')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="measurements">Medidas / observações físicas</label>
                                            <textarea name="measurements" id="measurements" rows="3" class="form-control">{{ old('measurements', $data->measurements) }}</textarea>
                                            @error('measurements')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Senha --}}
                            <div class="group-box">
                                <div class="group-header">
                                    <h4><i class="fa fa-lock"></i> Segurança</h4>
                                    <p>Preencha apenas se quiser alterar a senha atual.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Nova senha</label>
                                            <input type="password" name="password" id="password" class="form-control"
                                                maxlength="255" autocomplete="off">
                                            @error('password')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary btn-lg-action">
                                <i class="fa fa-save"></i> Salvar alterações
                            </button>

                            <a href="{{ route('registration.user.index') }}" class="btn btn-default btn-lg-action">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Coluna direita --}}
                <div class="col-md-4">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-address-card"></i> Resumo do cadastro
                            </h3>
                            <div class="section-subtitle">
                                Informações rápidas e foto do usuário.
                            </div>
                        </div>

                        <div class="box-body">
                            <div class="avatar-card">
                                <div class="text-center" style="margin-bottom: 15px;">
                                    @if ($currentPhoto)
                                        <a href="{{ asset($currentPhoto) }}" target="_blank" title="Ver imagem atual">
                                            <img src="{{ asset($currentPhoto) }}" alt="Imagem atual"
                                                class="avatar-current">
                                        </a>
                                    @else
                                        <div
                                            style="width:160px;height:160px;border-radius:12px;background:#eef2f7;display:inline-flex;align-items:center;justify-content:center;border:1px solid #e5e7eb;">
                                            <i class="fa fa-user" style="font-size:46px;color:#9aa4b2;"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="file_image">Foto / Avatar</label>
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <span class="btn btn-default btn-file">
                                                Escolher <input type="file" name="file_image" id="file_image"
                                                    accept="image/*">
                                            </span>
                                        </span>
                                        <input type="text" class="form-control" readonly id="file_image_name"
                                            placeholder="Nenhum arquivo escolhido">
                                        <span class="input-group-btn">
                                            <button class="btn btn-warning" type="button" id="file_image_clear"
                                                title="Remover arquivo">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </span>
                                    </div>
                                    @error('file_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">JPG, PNG ou WEBP • máximo de 5MB</small>
                                </div>

                                <div id="file_image_preview_wrap" style="display:none; margin-top:15px;">
                                    <div style="font-weight:600; margin-bottom:8px;">Pré-visualização:</div>
                                    <img id="file_image_preview" src="#" alt="Pré-visualização"
                                        class="avatar-preview">
                                </div>
                            </div>

                            <div class="divider-space"></div>

                            <div class="mini-info">
                                <strong>UUID</strong>
                                <span>{{ $data->uuid ?? '—' }}</span>
                            </div>

                            <div class="mini-info">
                                <strong>Conta vinculada</strong>
                                <span>{{ $data->account->name ?? '—' }}</span>
                            </div>

                            <div class="mini-info">
                                <strong>Status atual</strong>
                                <span>
                                    @if (!empty($statusValue))
                                        <span class="label label-{{ $statusClass }}">{{ $statusValue }}</span>
                                    @else
                                        —
                                    @endif
                                </span>
                            </div>

                            <div class="mini-info">
                                <strong>Permissão atual</strong>
                                <span>
                                    @if (($data->permission ?? null) == '1')
                                        <span class="badge-soft">Administrador</span>
                                    @else
                                        <span class="badge-soft">Usuário</span>
                                    @endif
                                </span>
                            </div>

                            <div class="mini-info">
                                <strong>Cadastro criado em</strong>
                                <span>
                                    {{ !empty($data->created_at) ? formatDateTimeToView($data->created_at) : '—' }}
                                </span>
                            </div>

                            <div class="mini-info">
                                <strong>Última atualização</strong>
                                <span>
                                    {{ !empty($data->updated_at) ? formatDateTimeToView($data->updated_at) : '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>

    @push('scripts')
        <script>
            function onlyDigits(value) {
                return (value || '').replace(/\D/g, '');
            }

            (function() {
                var cepInput = document.getElementById('zipcode');
                var btn = document.getElementById('btn-cep');
                var loading = document.getElementById('cep-loading');
                var errBox = document.getElementById('zipcode_error');
                var stateSel = document.getElementById('state');
                var address = document.getElementById('address');
                var district = document.getElementById('district');
                var city = document.getElementById('city');

                if (!cepInput) return;

                function showError(message) {
                    if (!errBox) return;
                    errBox.style.display = 'block';
                    errBox.textContent = message;
                }

                function clearError() {
                    if (!errBox) return;
                    errBox.style.display = 'none';
                    errBox.textContent = '';
                }

                function toggleLoading(show) {
                    if (!loading) return;
                    loading.style.display = show ? 'inline-block' : 'none';
                }

                cepInput.addEventListener('input', function(e) {
                    var v = onlyDigits(e.target.value).slice(0, 8);
                    e.target.value = v.length > 5 ? v.slice(0, 5) + '-' + v.slice(5) : v;
                });

                function fetchCEP() {
                    clearError();

                    var cep = onlyDigits(cepInput.value);
                    if (cep.length !== 8) {
                        showError('Informe um CEP válido com 8 dígitos.');
                        return;
                    }

                    toggleLoading(true);

                    fetch('https://viacep.com.br/ws/' + cep + '/json/')
                        .then(function(response) {
                            if (!response.ok) throw new Error('Erro ao consultar CEP');
                            return response.json();
                        })
                        .then(function(data) {
                            if (data.erro) {
                                showError('CEP não encontrado.');
                                return;
                            }

                            if (address && !address.value) address.value = data.logradouro || '';
                            if (district && !district.value) district.value = data.bairro || '';
                            if (city && !city.value) city.value = data.localidade || '';
                            if (stateSel && data.uf) stateSel.value = data.uf;
                        })
                        .catch(function() {
                            showError('Falha ao consultar o CEP. Tente novamente.');
                        })
                        .finally(function() {
                            toggleLoading(false);
                        });
                }

                if (btn) btn.addEventListener('click', fetchCEP);
                cepInput.addEventListener('blur', function() {
                    if (onlyDigits(cepInput.value).length === 8) {
                        fetchCEP();
                    }
                });
            })();

            (function() {
                var input = document.getElementById('file_image');
                var nameField = document.getElementById('file_image_name');
                var clearBtn = document.getElementById('file_image_clear');
                var previewWrap = document.getElementById('file_image_preview_wrap');
                var previewImg = document.getElementById('file_image_preview');
                var maxMB = 5;

                function clearFile() {
                    if (input) input.value = '';
                    if (nameField) nameField.value = '';
                    if (previewWrap) previewWrap.style.display = 'none';
                    if (previewImg) previewImg.src = '#';
                }

                function updatePreview(file) {
                    if (!file) {
                        clearFile();
                        return;
                    }

                    var sizeMB = file.size / (1024 * 1024);
                    if (sizeMB > maxMB) {
                        alert('O arquivo excede o limite de ' + maxMB + 'MB.');
                        clearFile();
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        alert('Selecione apenas uma imagem válida.');
                        clearFile();
                        return;
                    }

                    if (nameField) nameField.value = file.name;

                    var reader = new FileReader();
                    reader.onload = function(e) {
                        if (previewImg) previewImg.src = e.target.result;
                        if (previewWrap) previewWrap.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }

                if (input) {
                    input.addEventListener('change', function(e) {
                        var file = e.target.files && e.target.files[0];
                        updatePreview(file);
                    });
                }

                if (clearBtn) {
                    clearBtn.addEventListener('click', clearFile);
                }
            })();
        </script>
    @endpush
@endsection
