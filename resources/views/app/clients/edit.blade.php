@extends('layouts.app')
@section('title', 'Editar Cliente')
@section('content')
<section class="content-header"><h1>Editar Cliente</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('clients.update',$client) }}">@csrf @method('PUT') @include('app.clients.form')<button class="btn btn-primary">Atualizar</button></form></div></div></section>
@endsection
