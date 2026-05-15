@extends('layouts.app')
@section('title', 'Novo Cliente')
@section('content')
<section class="content-header"><h1>Novo Cliente</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('clients.store') }}">@csrf @include('app.clients.form')<button class="btn btn-primary">Salvar</button></form></div></div></section>
@endsection
