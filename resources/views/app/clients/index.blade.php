@extends('layouts.app')
@section('title', 'Clientes')
@section('content')
<section class="content-header"><h1>Clientes <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">Novo</a></h1></section>
<section class="content"><div class="box"><div class="box-body table-responsive"><table class="table table-bordered"><thead><tr><th>ID</th><th>Nome</th><th>Documento</th><th>Email</th><th>Telefone</th><th>Ações</th></tr></thead><tbody>@forelse($clients as $client)<tr><td>{{ $client->id }}</td><td>{{ $client->name }}</td><td>{{ $client->document }}</td><td>{{ $client->email }}</td><td>{{ $client->phone }}</td><td><a class="btn btn-xs btn-warning" href="{{ route('clients.edit',$client) }}">Editar</a> <form method="POST" action="{{ route('clients.destroy',$client) }}" style="display:inline" onsubmit="return confirm('Excluir cliente?')">@csrf @method('DELETE') <button class="btn btn-xs btn-danger">Excluir</button></form></td></tr>@empty<tr><td colspan="6">Sem registros.</td></tr>@endforelse</tbody></table>{{ $clients->links() }}</div></div></section>
@endsection
