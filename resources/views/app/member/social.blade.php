@extends('layouts.app')
@section('title', 'Social')

@section('content')
    <section class="content-header">
        <h1>Social <small>Timeline</small></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                @forelse($posts as $post)
                    <div class="box box-widget" style="border-radius:14px; overflow:hidden;">
                        <div class="box-header with-border">
                            <div class="user-block">
                                <img class="img-circle" src="{{ $post->user && $post->user->path_image ? asset($post->user->path_image) : 'https://ui-avatars.com/api/?name=' . urlencode($post->user->name ?? 'SV') . '&background=111111&color=ffffff' }}" alt="User Image">
                                <span class="username"><a href="#">{{ $post->user->name ?? 'SVVEESAR' }}</a></span>
                                <span class="description">{{ $post->created_at ? $post->created_at->diffForHumans() : '' }}</span>
                            </div>
                        </div>
                        <div class="box-body">
                            @if(!empty($post->content))
                                <p style="font-size:20px; line-height:1.5;">{{ $post->content }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">Nenhuma postagem encontrada.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
