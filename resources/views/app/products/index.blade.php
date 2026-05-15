@extends('layouts.app')
@section('title', 'Produtos')
@section('content')
<section class="content-header"><h1>Produtos <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Novo</a></h1></section>
<section class="content"><div class="box"><div class="box-body table-responsive"><table class="table table-bordered"><thead><tr><th>ID</th><th>Nome</th><th>Código</th><th>Preço</th><th>Ativo</th><th>Ações</th></tr></thead><tbody>@forelse($products as $product)<tr><td>{{ $product->id }}</td><td>{{ $product->name }}</td><td>{{ $product->code }}</td><td>R$ {{ number_format($product->price,2,',','.') }}</td><td>{{ $product->active ? 'Sim':'Não' }}</td><td><a class="btn btn-xs btn-warning" href="{{ route('products.edit',$product) }}">Editar</a> <form method="POST" action="{{ route('products.destroy',$product) }}" style="display:inline" onsubmit="return confirm('Excluir produto?')">@csrf @method('DELETE') <button class="btn btn-xs btn-danger">Excluir</button></form></td></tr>@empty<tr><td colspan="6">Sem registros.</td></tr>@endforelse</tbody></table>{{ $products->links() }}</div></div></section>
@endsection
