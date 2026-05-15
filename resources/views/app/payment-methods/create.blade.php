@extends('layouts.app')
@section('title', 'Nova Forma de Pagamento')
@section('content')
<section class="content-header"><h1>Nova Forma de Pagamento</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('payment-methods.store') }}">@csrf @include('app.payment-methods.form')<button class="btn btn-primary">Salvar</button></form></div></div></section>
@endsection
