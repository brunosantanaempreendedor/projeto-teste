@extends('layouts.app')
@section('title', 'Detalhe da Venda')
@section('content')
<section class="content-header"><h1>Venda #{{ $sale->id }}</h1></section>
<section class="content"><div class="box"><div class="box-body">
<p><strong>Cliente:</strong> {{ $sale->client?->name ?? 'Não informado' }}</p>
<p><strong>Vendedor:</strong> {{ $sale->user?->name ?? 'Não informado' }}</p>
<p><strong>Forma de pagamento:</strong> {{ $sale->paymentMethod?->name ?? 'Não informado' }}</p>
<p><strong>Data:</strong> {{ $sale->sale_date?->format('d/m/Y') ?? '-' }}</p>
<p><strong>Subtotal:</strong> R$ {{ number_format($sale->subtotal,2,',','.') }}</p>
<p><strong>Total:</strong> R$ {{ number_format($sale->total,2,',','.') }}</p>
<h4>Itens</h4>
<table class="table table-bordered"><thead><tr><th>Produto</th><th>Qtd</th><th>Unitário</th><th>Total</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td>{{ $item->product?->name ?? 'Produto removido' }}</td><td>{{ number_format($item->quantity,2,',','.') }}</td><td>R$ {{ number_format($item->unit_price,2,',','.') }}</td><td>R$ {{ number_format($item->total,2,',','.') }}</td></tr>@endforeach</tbody></table>
<h4>Parcelas</h4>
<table class="table table-bordered"><thead><tr><th>#</th><th>Vencimento</th><th>Valor</th><th>Status</th><th>Ação</th></tr></thead><tbody>@foreach($sale->installments as $installment)<tr><td>{{ $installment->installment_number }}</td><td>{{ $installment->due_date?->format('d/m/Y') ?? '-' }}</td><td>R$ {{ number_format($installment->amount,2,',','.') }}</td><td>{{ $installment->status === 'paid' ? 'Paga' : 'Pendente' }}</td><td>@if($installment->status !== 'paid')<form method="POST" action="{{ route('sales.installments.pay', [$sale, $installment]) }}" style="display:inline" onsubmit="return confirm('Confirmar pagamento desta parcela?')">@csrf<button class="btn btn-success btn-xs">Pagar</button></form>@else<span class="label label-success">Pago</span>@endif</td></tr>@endforeach</tbody></table>
</div></div></section>
@endsection
