@extends('layouts.app')
@section('title', 'Novo Produto')
@section('content')
<section class="content-header"><h1>Novo Produto</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('products.store') }}">@csrf @include('app.products.form')<button class="btn btn-primary">Salvar</button></form></div></div></section>
@endsection
