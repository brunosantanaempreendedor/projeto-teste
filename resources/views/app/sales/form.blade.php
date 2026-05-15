@php
$editing = isset($sale);
$oldItems = old('items', $editing ? $sale->items->map(fn($i)=>['product_id'=>$i->product_id,'quantity'=>$i->quantity,'unit_price'=>$i->unit_price])->toArray() : [['product_id'=>'','quantity'=>1,'unit_price'=>'']]);
$oldInstallments = old('installments', $editing ? $sale->installments->map(fn($i)=>['installment_number'=>$i->installment_number,'due_date'=>$i->due_date->format('Y-m-d'),'amount'=>$i->amount,'status'=>$i->status])->toArray() : [['installment_number'=>1,'due_date'=>now()->format('Y-m-d'),'amount'=>0,'status'=>'pending']]);
@endphp
<div class="row">
<div class="col-md-4"><div class="form-group"><label>Cliente (opcional)</label><select name="client_id" class="form-control"><option value="">Sem cliente</option>@foreach($clients as $client)<option value="{{ $client->id }}" {{ old('client_id',$sale->client_id ?? '')==$client->id?'selected':'' }}>{{ $client->name }}</option>@endforeach</select></div></div>
<div class="col-md-4"><div class="form-group"><label>Forma pagamento</label><select name="payment_method_id" class="form-control" required>@foreach($paymentMethods as $pm)<option value="{{ $pm->id }}" {{ old('payment_method_id',$sale->payment_method_id ?? '')==$pm->id?'selected':'' }}>{{ $pm->name }}</option>@endforeach</select></div></div>
<div class="col-md-4"><div class="form-group"><label>Data</label><input type="date" name="sale_date" class="form-control" value="{{ old('sale_date', isset($sale)?$sale->sale_date->format('Y-m-d'):now()->format('Y-m-d')) }}" required></div></div>
</div>
<div class="form-group"><label>Observações</label><textarea name="notes" class="form-control">{{ old('notes',$sale->notes ?? '') }}</textarea></div>
<h4>Itens</h4>
<table class="table table-bordered" id="items-table"><thead><tr><th>Produto</th><th>Qtd</th><th>Unitário</th><th>Total</th><th></th></tr></thead><tbody></tbody></table>
<button type="button" class="btn btn-default" id="add-item">Adicionar item</button>
<div class="row" style="margin-top:12px"><div class="col-md-4"><div class="form-group"><label>Parcelas</label><input type="number" min="1" max="120" name="installments_count" id="installments-count" class="form-control" value="{{ old('installments_count',$sale->installments_count ?? 1) }}"></div></div><div class="col-md-4"><div class="form-group"><label>Subtotal</label><input type="text" id="subtotal" class="form-control" readonly></div></div><div class="col-md-4"><div class="form-group"><label>Total</label><input type="text" id="total" class="form-control" readonly></div></div></div>
<h4>Parcelas</h4>
<table class="table table-bordered" id="installments-table"><thead><tr><th>#</th><th>Vencimento</th><th>Valor</th><th>Status</th><th>Ação</th></tr></thead><tbody></tbody></table>

<script>
window.products = @json($products->map(fn($p)=>['id'=>$p->id,'name'=>$p->name,'price'=>(float)$p->price])->values());
window.oldItems = @json($oldItems);
window.oldInstallments = @json($oldInstallments);
</script>
@push('scripts')
<script>
(function(){
function money(v){return 'R$ '+(v||0).toFixed(2).replace('.',',');}
function productOptions(selected){var opts='<option value="">Selecione</option>'; window.products.forEach(function(p){opts += '<option value="'+p.id+'" data-price="'+p.price+'" '+(String(selected)===String(p.id)?'selected':'')+'>'+p.name+'</option>';}); return opts;}
function reindexItems(){ $('#items-table tbody tr').each(function(i){ $(this).find('.item-product').attr('name','items['+i+'][product_id]'); $(this).find('.item-qty').attr('name','items['+i+'][quantity]'); $(this).find('.item-price').attr('name','items['+i+'][unit_price]'); }); }
function addItem(item){var tr=$('<tr>'); tr.append('<td><select class="form-control item-product" required>'+productOptions(item.product_id)+'</select></td>'); tr.append('<td><input type="number" class="form-control item-qty" step="0.01" min="0.01" value="'+(item.quantity||1)+'" required></td>'); tr.append('<td><input type="number" class="form-control item-price" step="0.01" min="0.01" value="'+(item.unit_price||'')+'" required></td>'); tr.append('<td class="item-total">R$ 0,00</td>'); tr.append('<td><button type="button" class="btn btn-danger btn-xs remove-item">x</button></td>'); $('#items-table tbody').append(tr); if(!item.unit_price){var p=tr.find('.item-product option:selected').data('price'); if(p) tr.find('.item-price').val(p);} reindexItems(); calc();}
function calc(){var subtotal=0; $('#items-table tbody tr').each(function(){var q=parseFloat($(this).find('.item-qty').val()||0), p=parseFloat($(this).find('.item-price').val()||0), t=q*p; subtotal+=t; $(this).find('.item-total').text(money(t));}); subtotal=Math.round(subtotal*100)/100; $('#subtotal,#total').val(money(subtotal)); rebuildInstallments(subtotal);}
function rebuildInstallments(total){var count=parseInt($('#installments-count').val()||1); if(count<1) count=1; var tbody=$('#installments-table tbody'); var existing={}; tbody.find('tr').each(function(){var n=$(this).find('.inst-number').val(); existing[n]={due:$(this).find('.inst-due').val(),status:$(this).find('.inst-status').val()};}); tbody.empty(); var base=Math.floor((total/count)*100)/100; var sum=0; for(var i=1;i<=count;i++){var amount=base; if(i===count){amount=Math.round((total-sum)*100)/100;} sum+=amount; var ex=existing[i]||{}; var due=ex.due||new Date().toISOString().slice(0,10); var status=(ex.status==='paid'?'paid':'pending'); var statusText=(status==='paid'?'Pago':'Pendente'); var btnClass=(status==='paid'?'btn-success':'btn-default'); var btnLabel=(status==='paid'?'Pago':'Pagar'); tbody.append('<tr><td>'+i+'<input type="hidden" class="inst-number" name="installments['+(i-1)+'][installment_number]" value="'+i+'"></td><td><input type="date" class="form-control inst-due" name="installments['+(i-1)+'][due_date]" value="'+due+'" required></td><td><input type="number" class="form-control inst-amount" step="0.01" min="0.01" name="installments['+(i-1)+'][amount]" value="'+amount.toFixed(2)+'" required></td><td><span class="inst-status-text">'+statusText+'</span><input type="hidden" class="inst-status" name="installments['+(i-1)+'][status]" value="'+status+'"></td><td><button type="button" class="btn btn-xs '+btnClass+' inst-pay-btn">'+btnLabel+'</button></td></tr>'); }}
$('#add-item').on('click',function(){addItem({});});
$('#items-table').on('change','.item-product',function(){var price=$(this).find('option:selected').data('price'); if(price) $(this).closest('tr').find('.item-price').val(price); calc();});
$('#items-table').on('input','.item-qty,.item-price',calc);
$('#items-table').on('click','.remove-item',function(){$(this).closest('tr').remove(); reindexItems(); calc();});
$('#installments-count').on('input',calc);
( $('#installments-table') ).on('click','.inst-pay-btn',function(){var row=$(this).closest('tr'); var input=row.find('.inst-status'); var txt=row.find('.inst-status-text'); var current=input.val()==='paid'?'paid':'pending'; var next=current==='paid'?'pending':'paid'; input.val(next); if(next==='paid'){txt.text('Pago'); $(this).removeClass('btn-default').addClass('btn-success').text('Pago');} else {txt.text('Pendente'); $(this).removeClass('btn-success').addClass('btn-default').text('Pagar');}});
( $('form').first()).on('submit', function(){ reindexItems(); });
(window.oldItems||[]).forEach(addItem); if((window.oldItems||[]).length===0){addItem({});}
calc();
})();
</script>
@endpush
