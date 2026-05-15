@extends('layouts.app')
@section('title', 'Cadastrar Postagem')

@section('content')
    <section class="content-header">
        <h1>
            Cadastrar Postagem <small>Novo registro</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li><a href="{{ route('post.index') }}">Postagens</a></li>
            <li class="active">Cadastrar</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Nova Postagem</h3>
            </div>

            <form method="POST" action="{{ route('post.store') }}">
                @csrf

                <div class="box-body">
                    <div class="row">
                        {{-- Conteúdo --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="content">Conteúdo da postagem *</label>
                                <textarea name="content" id="content" rows="8" class="form-control" required
                                    placeholder="Digite o conteúdo da postagem...">{{ old('content') }}</textarea>
                                @error('content')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">
                                    Escreva a descrição ou mensagem principal da postagem.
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
                                                <i class="fa fa-file-text-o" style="font-size:20px; color:#999;"></i>
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <h4 class="media-heading">Nova postagem</h4>
                                            <small class="text-muted">Prévia do conteúdo digitado</small>
                                            <p id="preview-content" style="margin-top:10px; white-space: pre-line;">
                                                O conteúdo da postagem aparecerá aqui...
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

                    <a href="{{ route('post.index') }}" class="btn btn-default">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </section>

    @push('scripts')
        <script>
            (function() {
                var contentInput = document.getElementById('content');
                var previewContent = document.getElementById('preview-content');

                function updatePreview() {
                    var contentText = contentInput && contentInput.value.trim().length ?
                        contentInput.value :
                        'O conteúdo da postagem aparecerá aqui...';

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
