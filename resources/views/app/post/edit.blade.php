@extends('layouts.app')
@section('title', 'Editar Postagem')

@push('styles')
    <style>
        .post-edit-page .box {
            border-top: 3px solid #3c8dbc;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .post-edit-page .box-header.with-border {
            border-bottom: 1px solid #f0f0f0;
        }

        .post-edit-page .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .post-edit-page .section-subtitle {
            font-size: 12px;
            color: #8a8f98;
            margin-top: 4px;
        }

        .post-edit-page .group-box {
            background: #fff;
            border: 1px solid #eef1f5;
            border-radius: 8px;
            padding: 18px 15px 5px 15px;
            margin-bottom: 18px;
        }

        .post-edit-page .group-box.group-highlight {
            background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        }

        .post-edit-page .group-header {
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e5e7eb;
        }

        .post-edit-page .group-header h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #2c3e50;
        }

        .post-edit-page .group-header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #8a8f98;
        }

        .post-edit-page .form-group label {
            font-weight: 600;
            color: #374151;
        }

        .post-edit-page .form-control {
            border-radius: 6px;
            box-shadow: none;
            border-color: #d9e2ec;
        }

        .post-edit-page .form-control:focus {
            border-color: #3c8dbc;
            box-shadow: 0 0 0 2px rgba(60, 141, 188, .08);
        }

        .post-edit-page .help-block.text-danger,
        .post-edit-page .text-danger {
            font-size: 12px;
        }

        .post-edit-page .mini-info {
            background: #f9fafb;
            border: 1px solid #eceff3;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 15px;
        }

        .post-edit-page .mini-info strong {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .post-edit-page .mini-info span {
            font-size: 14px;
            color: #111827;
        }

        .post-edit-page .box-footer {
            background: #fcfcfd;
            border-top: 1px solid #edf1f5;
            padding: 16px;
        }

        .post-edit-page .btn-lg-action {
            min-width: 140px;
        }

        .post-edit-page .preview-card {
            background: #f8fafc;
            border: 1px solid #e8edf3;
            border-radius: 10px;
            padding: 15px;
        }

        .post-edit-page .badge-soft {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #eef6fb;
            color: #2f6f95;
        }

        .post-edit-page .post-preview-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
        }

        .post-edit-page .post-preview-avatar {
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

        .post-edit-page .post-preview-content {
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
            Editar Postagem <small>Alterar registro</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('post.index') }}">Postagens</a></li>
            <li class="active">Editar</li>
        </ol>
    </section>

    <section class="content post-edit-page">
        <form method="POST" action="{{ route('post.update', $uuidOrId) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-file-text-o"></i> Dados da Postagem
                            </h3>
                            <div class="section-subtitle">
                                Atualize apenas o conteúdo principal da postagem.
                            </div>
                        </div>

                        <div class="box-body">
                            <div class="group-box group-highlight">
                                <div class="group-header">
                                    <h4><i class="fa fa-pencil-square-o"></i> Conteúdo da postagem</h4>
                                    <p>Edite o texto principal que será exibido no feed.</p>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="content">Conteúdo *</label>
                                            <textarea name="content" id="content" rows="10" class="form-control" required
                                                placeholder="Digite o conteúdo da postagem...">{{ old('content', $data->content) }}</textarea>
                                            @error('content')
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

                            <a href="{{ route('post.index') }}" class="btn btn-default btn-lg-action">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="section-title">
                                <i class="fa fa-eye"></i> Resumo da postagem
                            </h3>
                            <div class="section-subtitle">
                                Informações rápidas e pré-visualização.
                            </div>
                        </div>

                        <div class="box-body">
                            <div class="preview-card">
                                <div class="post-preview-box">
                                    <div>
                                        <span class="post-preview-avatar">
                                            <i class="fa fa-file-text-o"></i>
                                        </span>

                                        <div style="display:inline-block; vertical-align:top; width:calc(100% - 65px);">
                                            <div style="font-weight:700; color:#111827;">
                                                Postagem
                                            </div>
                                            <div style="font-size:12px; color:#6b7280;">
                                                Pré-visualização do conteúdo
                                            </div>
                                        </div>
                                    </div>

                                    <div class="post-preview-content" id="preview-content">
                                        {{ old('content', $data->content ?: 'O conteúdo da postagem aparecerá aqui...') }}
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
                var contentInput = document.getElementById('content');
                var previewContent = document.getElementById('preview-content');

                function updatePreview() {
                    var contentText = contentInput && contentInput.value.trim().length
                        ? contentInput.value
                        : 'O conteúdo da postagem aparecerá aqui...';

                    if (previewContent) {
                        previewContent.textContent = contentText;
                    }
                }

                if (contentInput) {
                    contentInput.addEventListener('input', updatePreview);
                }

                updatePreview();
            })();
        </script>
    @endpush
@endsection
