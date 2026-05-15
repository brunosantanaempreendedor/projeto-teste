@extends('layouts.app')
@section('title', 'Nova Venda')
@section('content')
<section class="content-header"><h1>Nova Venda</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('sales.store') }}">@csrf @include('app.sales.form')<button class="btn btn-primary">Salvar venda</button></form></div></div></section>
@endsection
