@extends('layouts.app')
@section('title', 'Avisos')

@section('content')
    <section class="content-header">
        <h1>Avisos <small>Comunicados</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                @forelse($notifications as $item)
                    <div class="box box-solid box-default" style="border-radius:12px;">
                        <div class="box-header with-border">
                            <h3 class="box-title">{{ $item->title ?? 'Aviso' }}</h3>
                            <div class="box-tools pull-right">
                                <small class="text-muted">{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '' }}</small>
                            </div>
                        </div>
                        <div class="box-body">
                            {{ $item->description ?? 'Sem descrição.' }}
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">Nenhum aviso encontrado.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
