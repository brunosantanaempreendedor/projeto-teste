<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Client;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleInstallment;
use App\Models\User;
use App\Services\SaleService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    public function __construct(private readonly SaleService $saleService)
    {
    }

    public function index(Request $request)
    {
        $sales = Sale::with(['client', 'user', 'paymentMethod'])
            ->when($request->filled('client_id'), fn ($q) => $q->where('client_id', $request->integer('client_id')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->when($request->filled('payment_method_id'), fn ($q) => $q->where('payment_method_id', $request->integer('payment_method_id')))
            ->when($request->filled('date_start'), fn ($q) => $q->whereDate('sale_date', '>=', $request->input('date_start')))
            ->when($request->filled('date_end'), fn ($q) => $q->whereDate('sale_date', '<=', $request->input('date_end')))
            ->when($request->filled('min_total'), fn ($q) => $q->where('total', '>=', $request->input('min_total')))
            ->when($request->filled('max_total'), fn ($q) => $q->where('total', '<=', $request->input('max_total')))
            ->latest('sale_date')
            ->paginate(10)
            ->withQueryString();

        return view('app.sales.index', [
            'sales' => $sales,
            'clients' => Client::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('app.sales.create', $this->saleFormData());
    }

    public function store(SaleRequest $request)
    {
        try {
            $sale = $this->saleService->store($request->validated(), (int) auth()->id());
            return redirect()->route('sales.show', $sale)->with('success', 'Venda cadastrada com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar venda', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível salvar a venda.');
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['client', 'user', 'paymentMethod', 'items.product', 'installments']);
        return view('app.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load(['items', 'installments']);
        return view('app.sales.edit', $this->saleFormData(['sale' => $sale]));
    }

    public function update(SaleRequest $request, Sale $sale)
    {
        try {
            $this->saleService->update($sale, $request->validated());
            return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar venda', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível atualizar a venda.');
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            $this->saleService->destroy($sale);
            return redirect()->route('sales.index')->with('success', 'Venda excluída com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao excluir venda', ['error' => $e->getMessage()]);
            return back()->with('danger', 'Não foi possível excluir a venda.');
        }
    }

    public function pdf(Sale $sale)
    {
        $sale->load(['client', 'user', 'paymentMethod', 'items.product', 'installments']);
        return Pdf::loadView('app.sales.pdf', compact('sale'))->download('venda-'.$sale->id.'.pdf');
    }

    public function payInstallment(Sale $sale, SaleInstallment $installment)
    {
        if ((int) $installment->sale_id !== (int) $sale->id) {
            return back()->with('warning', 'Parcela inválida para esta venda.');
        }

        if ($installment->status === 'paid') {
            return back()->with('warning', 'Essa parcela já foi paga.');
        }

        try {
            DB::transaction(function () use ($installment) {
                $installment->update(['status' => 'paid']);
            });

            return back()->with('success', 'Parcela marcada como paga com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao pagar parcela', ['error' => $e->getMessage(), 'installment_id' => $installment->id]);
            return back()->with('danger', 'Não foi possível processar o pagamento da parcela.');
        }
    }

    private function saleFormData(array $extra = []): array
    {
        return array_merge([
            'clients' => Client::orderBy('name')->get(),
            'products' => Product::where('active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('active', true)->orderBy('name')->get(),
        ], $extra);
    }
}
