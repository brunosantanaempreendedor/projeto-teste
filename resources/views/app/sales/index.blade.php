@extends('layouts.app')
@section('title', 'Vendas')
@section('content')
<section class="content-header"><h1>Vendas <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">Nova venda</a></h1></section>
<section class="content">
<div class="box"><div class="box-body"><form class="row" method="GET">
<div class="col-md-2"><select name="client_id" class="form-control"><option value="">Cliente</option>@foreach($clients as $client)<option value="{{ $client->id }}" {{ request('client_id')==$client->id?'selected':'' }}>{{ $client->name }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="user_id" class="form-control"><option value="">Vendedor</option>@foreach($users as $user)<option value="{{ $user->id }}" {{ request('user_id')==$user->id?'selected':'' }}>{{ $user->name }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="payment_method_id" class="form-control"><option value="">Pagamento</option>@foreach($paymentMethods as $pm)<option value="{{ $pm->id }}" {{ request('payment_method_id')==$pm->id?'selected':'' }}>{{ $pm->name }}</option>@endforeach</select></div>
<div class="col-md-2"><input type="date" name="date_start" class="form-control" value="{{ request('date_start') }}"></div>
<div class="col-md-2"><input type="date" name="date_end" class="form-control" value="{{ request('date_end') }}"></div>
<div class="col-md-1"><input type="number" step="0.01" name="min_total" placeholder="Min" class="form-control" value="{{ request('min_total') }}"></div>
<div class="col-md-1"><input type="number" step="0.01" name="max_total" placeholder="Max" class="form-control" value="{{ request('max_total') }}"></div>
<div class="col-md-12" style="margin-top:8px"><button class="btn btn-default">Filtrar</button></div>
</form></div></div>
<div class="box"><div class="box-body table-responsive"><table class="table table-bordered"><thead><tr><th>ID</th><th>Cliente</th><th>Vendedor</th><th>Pagamento</th><th>Data</th><th>Total</th><th>Parcelas</th><th>Ações</th></tr></thead><tbody>@forelse($sales as $sale)<tr><td>{{ $sale->id }}</td><td>{{ $sale->client?->name ?? '-' }}</td><td>{{ $sale->user?->name ?? 'Não informado' }}</td><td>{{ $sale->paymentMethod?->name ?? 'Não informado' }}</td><td>{{ $sale->sale_date?->format('d/m/Y') ?? '-' }}</td><td>R$ {{ number_format($sale->total,2,',','.') }}</td><td>{{ $sale->installments_count }}</td><td><a class="btn btn-xs btn-info" href="{{ route('sales.show',['sale' => $sale->id]) }}">Ver</a> <a class="btn btn-xs btn-warning" href="{{ route('sales.edit',['sale' => $sale->id]) }}">Editar</a> <a class="btn btn-xs btn-default" href="{{ route('sales.pdf',['sale' => $sale->id]) }}">PDF</a> <form method="POST" action="{{ route('sales.destroy',['sale' => $sale->id]) }}" style="display:inline" onsubmit="return confirm('Excluir venda?')">@csrf @method('DELETE') <button class="btn btn-xs btn-danger">Excluir</button></form></td></tr>@empty<tr><td colspan="8">Sem registros.</td></tr>@endforelse</tbody></table>{{ $sales->links() }}</div></div>
</section>
@endsection
