@extends('layouts.app')
@section('title', 'Editar Forma de Pagamento')
@section('content')
<section class="content-header"><h1>Editar Forma de Pagamento</h1></section>
<section class="content"><div class="box"><div class="box-body"><form method="POST" action="{{ route('payment-methods.update',$paymentMethod) }}">@csrf @method('PUT') @include('app.payment-methods.form')<button class="btn btn-primary">Atualizar</button></form></div></div></section>
@endsection
