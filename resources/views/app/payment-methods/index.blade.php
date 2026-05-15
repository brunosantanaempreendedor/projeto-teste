@extends('layouts.app')
@section('title', 'Formas de Pagamento')
@section('content')
<section class="content-header"><h1>Formas de Pagamento <a href="{{ route('payment-methods.create') }}" class="btn btn-primary btn-sm">Nova</a></h1></section>
<section class="content"><div class="box"><div class="box-body table-responsive"><table class="table table-bordered"><thead><tr><th>ID</th><th>Nome</th><th>Ativo</th><th>Ações</th></tr></thead><tbody>@forelse($paymentMethods as $method)<tr><td>{{ $method->id }}</td><td>{{ $method->name }}</td><td>{{ $method->active ? 'Sim':'Não' }}</td><td><a class="btn btn-xs btn-warning" href="{{ route('payment-methods.edit',$method) }}">Editar</a> <form method="POST" action="{{ route('payment-methods.destroy',$method) }}" style="display:inline" onsubmit="return confirm('Excluir forma de pagamento?')">@csrf @method('DELETE') <button class="btn btn-xs btn-danger">Excluir</button></form></td></tr>@empty<tr><td colspan="4">Sem registros.</td></tr>@endforelse</tbody></table>{{ $paymentMethods->links() }}</div></div></section>
@endsection
