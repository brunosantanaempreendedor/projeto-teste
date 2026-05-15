@extends('layouts.app')
@section('title', 'Editar Produto')
@section('content')
<section class="content-header"><h1>Editar Produto</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('products.update',$product) }}">@csrf @method('PUT') @include('app.products.form')<button class="btn btn-primary">Atualizar</button></form></div></div></section>
@endsection
