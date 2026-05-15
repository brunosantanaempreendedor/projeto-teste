<h2>Venda #{{ $sale->id }}</h2>
<p>Cliente: {{ $sale->client?->name ?? 'Não informado' }}</p><p>Vendedor: {{ $sale->user?->name ?? 'Não informado' }}</p><p>Pagamento: {{ $sale->paymentMethod?->name ?? 'Não informado' }}</p><p>Data: {{ $sale->sale_date?->format('d/m/Y') ?? '-' }}</p>
<table width="100%" border="1" cellspacing="0" cellpadding="5"><thead><tr><th>Produto</th><th>Qtd</th><th>Unitário</th><th>Total</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td>{{ $item->product?->name ?? 'Produto removido' }}</td><td>{{ number_format($item->quantity,2,',','.') }}</td><td>{{ number_format($item->unit_price,2,',','.') }}</td><td>{{ number_format($item->total,2,',','.') }}</td></tr>@endforeach</tbody></table>
<h4>Parcelas</h4>
<table width="100%" border="1" cellspacing="0" cellpadding="5"><thead><tr><th>#</th><th>Vencimento</th><th>Valor</th><th>Status</th></tr></thead><tbody>@foreach($sale->installments as $i)<tr><td>{{ $i->installment_number }}</td><td>{{ $i->due_date?->format('d/m/Y') ?? '-' }}</td><td>{{ number_format($i->amount,2,',','.') }}</td><td>{{ $i->status }}</td></tr>@endforeach</tbody></table>
<p><strong>Subtotal:</strong> R$ {{ number_format($sale->subtotal,2,',','.') }}</p>
<p><strong>Total:</strong> R$ {{ number_format($sale->total,2,',','.') }}</p>
