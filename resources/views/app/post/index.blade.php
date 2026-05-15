@extends('layouts.app')
@section('title', 'Postagens')

@section('content')
    <section class="content-header">
        <h1>
            Postagens <small>Cadastro e listagem</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li class="active">Postagens</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Lista de Postagens</h3>

                <div class="box-tools pull-right">
                    <a href="{{ route('post.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Nova Postagem
                    </a>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Conteúdo</th>
                            <th>Usuário</th>
                            <th>Conta</th>
                            <th>Comentários</th>
                            <th>Curtidas</th>
                            <th>Criado em</th>
                            <th style="width: 130px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $post)
                            @php
                                $uuidOrId = $post->uuid ?? ($post->id ?? null);

                                $commentsCount = 0;
                                if (!empty($post->comments)) {
                                    $commentsCount = is_array($post->comments)
                                        ? count($post->comments)
                                        : count(json_decode($post->comments, true) ?? []);
                                }

                                $likesCount = 0;
                                if (!empty($post->likes)) {
                                    $likesCount = is_array($post->likes)
                                        ? count($post->likes)
                                        : count(json_decode($post->likes, true) ?? []);
                                }
                            @endphp

                            <tr>
                                <td style="max-width: 320px;">
                                    @if (!empty($post->content))
                                        {{ \Illuminate\Support\Str::limit($post->content, 120) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>{{ $post->user->name ?? '—' }}</td>

                                <td>{{ $post->account->name ?? '—' }}</td>

                                <td>
                                    <span class="label label-primary">{{ $commentsCount }}</span>
                                </td>

                                <td>
                                    <span class="label label-success">{{ $likesCount }}</span>
                                </td>

                                <td>
                                    {{ !empty($post->created_at) ? formatDateTimeToView($post->created_at) : '—' }}
                                </td>

                                <td>
                                    <a href="{{ route('post.edit', $uuidOrId) }}" class="btn btn-xs btn-primary"
                                        title="Editar">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('post.delete', $uuidOrId) }}" method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Tem certeza que deseja apagar esta postagem?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-xs btn-danger" title="Apagar">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Nenhuma postagem encontrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if (method_exists($data, 'links'))
                    <div class="text-center">
                        {{ $data->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
