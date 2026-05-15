@extends('layouts.app')
@section('title', 'Cadastrar Notificação')

@section('content')
    <section class="content-header">
        <h1>
            Cadastrar Notificação <small>Novo registro</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('notification.index') }}">Notificações</a></li>
            <li class="active">Cadastrar</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Nova Notificação</h3>
            </div>

            <form method="POST" action="{{ route('notification.store') }}">
                @csrf

                <div class="box-body">
                    <div class="row">
                        {{-- Título --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title">Título *</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ old('title') }}" required maxlength="255"
                                    placeholder="Digite o título da notificação...">
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">
                                    Informe o título principal da notificação.
                                </small>
                            </div>
                        </div>

                        {{-- Descrição --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description">Descrição</label>
                                <textarea name="description" id="description" rows="8" class="form-control"
                                    placeholder="Digite a descrição da notificação...">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">
                                    Escreva a mensagem ou descrição complementar da notificação.
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- Preview --}}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-default" style="margin-top: 10px;">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Pré-visualização</h3>
                                </div>
                                <div class="box-body">
                                    <div class="media">
                                        <div class="media-left">
                                            <div
                                                style="width:50px; height:50px; border-radius:50%; background:#f0f0f0; display:flex; align-items:center; justify-content:center;">
                                                <i class="fa fa-bell-o" style="font-size:20px; color:#999;"></i>
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <h4 class="media-heading" id="preview-title">Nova notificação</h4>
                                            <small class="text-muted">Prévia da notificação digitada</small>
                                            <p id="preview-description" style="margin-top:10px; white-space: pre-line;">
                                                A descrição da notificação aparecerá aqui...
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Salvar
                    </button>

                    <a href="{{ route('notification.index') }}" class="btn btn-default">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </section>

    @push('scripts')
        <script>
            (function() {
                var titleInput = document.getElementById('title');
                var descriptionInput = document.getElementById('description');
                var previewTitle = document.getElementById('preview-title');
                var previewDescription = document.getElementById('preview-description');

                function updatePreview() {
                    var titleText = titleInput && titleInput.value.trim().length ?
                        titleInput.value :
                        'Nova notificação';

                    var descriptionText = descriptionInput && descriptionInput.value.trim().length ?
                        descriptionInput.value :
                        'A descrição da notificação aparecerá aqui...';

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
