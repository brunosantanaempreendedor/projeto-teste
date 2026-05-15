@extends('layouts.app')
@section('title', 'Editar Notificação')

@push('styles')
    <style>
        .notification-edit-page .box {
            border-top: 3px solid #3c8dbc;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .notification-edit-page .box-header.with-border {
            border-bottom: 1px solid #f0f0f0;
        }

        .notification-edit-page .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notification-edit-page .section-subtitle {
            font-size: 12px;
            color: #8a8f98;
            margin-top: 4px;
        }

        .notification-edit-page .group-box {
            background: #fff;
            border: 1px solid #eef1f5;
            border-radius: 8px;
            padding: 18px 15px 5px 15px;
            margin-bottom: 18px;
        }

        .notification-edit-page .group-box.group-highlight {
            background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        }

        .notification-edit-page .group-header {
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e5e7eb;
        }

        .notification-edit-page .group-header h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #2c3e50;
        }

        .notification-edit-page .group-header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #8a8f98;
        }

        .notification-edit-page .form-group label {
            font-weight: 600;
            color: #374151;
        }

        .notification-edit-page .form-control {
            border-radius: 6px;
            box-shadow: none;
            border-color: #d9e2ec;
        }

        .notification-edit-page .form-control:focus {
            border-color: #3c8dbc;
            box-shadow: 0 0 0 2px rgba(60, 141, 188, .08);
        }

        .notification-edit-page .help-block.text-danger,
        .notification-edit-page .text-danger {
            font-size: 12px;
        }

        .notification-edit-page .mini-info {
            background: #f9fafb;
            border: 1px solid #eceff3;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 15px;
        }

        .notification-edit-page .mini-info strong {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .notification-edit-page .mini-info span {
            font-size: 14px;
            color: #111827;
        }

        .notification-edit-page .box-footer {
            background: #fcfcfd;
            border-top: 1px solid #edf1f5;
            padding: 16px;
        }

        .notification-edit-page .btn-lg-action {
            min-width: 140px;
        }

        .notification-edit-page .preview-card {
            background: #f8fafc;
            border: 1px solid #e8edf3;
            border-radius: 10px;
            padding: 15px;
        }

        .notification-edit-page .badge-soft {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #eef6fb;
            color: #2f6f95;
        }

        .notification-edit-page .notification-preview-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
        }

        .notification-edit-page .notification-preview-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #eef2f7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9aa4b2;
            font-size: 18px;
            margin-right: 10px;
            vertical-align: top;
        }

        .notification-edit-page .notification-preview-content {
            white-space: pre-line;
            color: #374151;
            line-height: 1.6;
            margin-top: 12px;
        }
    </style>
@endpush

@section('content')
    @php
        $uuidOrId = $data->uuid ?? ($data->id ?? null);
    @endphp

    <section class="content-header">
        <h1>
            Editar Notificação <small>Alterar registro</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('notification.index') }}">Notificações</a></li>
            <li class="active">Editar</li>
        </ol>
    </section>

    <section class="content notification-edit-page">
        <form method="POST" action="{{ route('notification.update', $uuidOrId) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-bell-o"></i> Dados da Notificação
                            </h3>
                            <div class="section-subtitle">
                                Atualize o título e a descrição principal da notificação.
                            </div>
                        </div>

                        <div class="box-body">
                            <div class="group-box group-highlight">
                                <div class="group-header">
                                    <h4><i class="fa fa-pencil-square-o"></i> Conteúdo da notificação</h4>
                                    <p>Edite os dados que serão exibidos para o usuário.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="title">Título *</label>
                                            <input type="text" name="title" id="title" class="form-control"
                                                value="{{ old('title', $data->title) }}" required maxlength="255"
                                                placeholder="Digite o título da notificação...">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description">Descrição</label>
                                            <textarea name="description" id="description" rows="8" class="form-control"
                                                placeholder="Digite a descrição da notificação...">{{ old('description', $data->description) }}</textarea>
                                            @error('description')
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

                            <a href="{{ route('notification.index') }}" class="btn btn-default btn-lg-action">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-eye"></i> Resumo da notificação
                            </h3>
                            <div class="section-subtitle">
                                Informações rápidas e pré-visualização.
                            </div>
                        </div>

                        <div class="box-body">
                            <div class="preview-card">
                                <div class="notification-preview-box">
                                    <div>
                                        <span class="notification-preview-avatar">
                                            <i class="fa fa-bell-o"></i>
                                        </span>

                                        <div style="display:inline-block; vertical-align:top; width:calc(100% - 65px);">
                                            <div style="font-weight:700; color:#111827;" id="preview-title">
                                                {{ old('title', $data->title ?: 'Notificação') }}
                                            </div>
                                            <div style="font-size:12px; color:#6b7280;">
                                                Pré-visualização da notificação
                                            </div>
                                        </div>
                                    </div>

                                    <div class="notification-preview-content" id="preview-description">
                                        {{ old('description', $data->description ?: 'A descrição da notificação aparecerá aqui...') }}
                                    </div>
                                </div>
                            </div>

                            <div style="height: 8px;"></div>

                            <div class="mini-info">
                                <strong>UUID</strong>
                                <span>{{ $data->uuid ?? '—' }}</span>
                            </div>

                            <div class="mini-info">
                                <strong>Criado em</strong>
                                <span>{{ !empty($data->created_at) ? formatDateTimeToView($data->created_at) : '—' }}</span>
                            </div>

                            <div class="mini-info">
                                <strong>Última atualização</strong>
                                <span>{{ !empty($data->updated_at) ? formatDateTimeToView($data->updated_at) : '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>

    @push('scripts')
        <script>
            (function() {
                var titleInput = document.getElementById('title');
                var descriptionInput = document.getElementById('description');
                var previewTitle = document.getElementById('preview-title');
                var previewDescription = document.getElementById('preview-description');

                function updatePreview() {
                    var titleText = titleInput && titleInput.value.trim().length
                        ? titleInput.value
                        : 'Notificação';

                    var descriptionText = descriptionInput && descriptionInput.value.trim().length
                        ? descriptionInput.value
                        : 'A descrição da notificação aparecerá aqui...';

                    if (previewTitle) {
                        previewTitle.textContent = titleText;
                    }

                    if (previewDescription) {
                        previewDescription.textContent = descriptionText;
                    }
                }

                if (titleInput) {
                    titleInput.addEventListener('input', updatePreview);
                }

                if (descriptionInput) {
                    descriptionInput.addEventListener('input', updatePreview);
                }

                updatePreview();
            })();
        </script>
    @endpush
@endsection
