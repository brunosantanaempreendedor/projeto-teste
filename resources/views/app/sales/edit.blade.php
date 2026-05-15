@extends('layouts.app')
@section('title', 'Editar Venda')
@section('content')
<section class="content-header"><h1>Editar Venda #{{ $sale->id }}</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('sales.update', ['sale' => $sale->id]) }}">@csrf @method('PUT') @include('app.sales.form')<button class="btn btn-primary">Atualizar venda</button></form></div></div></section>
@endsection
