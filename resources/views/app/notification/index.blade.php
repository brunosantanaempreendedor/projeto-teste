@extends('layouts.app')
@section('title', 'Notificações')

@section('content')
    <section class="content-header">
        <h1>
            Notificações <small>Cadastro e listagem</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Início</a></li>
            <li class="active">Notificações</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Lista de Notificações</h3>

                <div class="box-tools pull-right">
                    <a href="{{ route('notification.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Nova Notificação
                    </a>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Descrição</th>
                            <th>Usuário</th>
                            <th>Conta</th>
                            <th>Criado em</th>
                            <th style="width: 130px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $notification)
                            @php
                                $uuidOrId = $notification->uuid ?? ($notification->id ?? null);
                            @endphp

                            <tr>
                                <td>{{ $notification->title ?? '—' }}</td>

                                <td style="max-width: 320px;">
                                    @if (!empty($notification->description))
                                        {{ \Illuminate\Support\Str::limit($notification->description, 120) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>{{ $notification->user->name ?? '—' }}</td>

                                <td>{{ $notification->account->name ?? '—' }}</td>

                                <td>
                                    {{ !empty($notification->created_at) ? formatDateTimeToView($notification->created_at) : '—' }}
                                </td>

                                <td>
                                    <a href="{{ route('notification.edit', $uuidOrId) }}" class="btn btn-xs btn-primary"
                                        title="Editar">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('notification.delete', $uuidOrId) }}" method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Tem certeza que deseja apagar esta notificação?');">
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
                                <td colspan="6" class="text-center">Nenhuma notificação encontrada.</td>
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
