<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Log;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->paginate(10);
        return view('app.payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('app.payment-methods.create');
    }

    public function store(PaymentMethodRequest $request)
    {
        try {
            PaymentMethod::create($request->validated() + ['active' => (bool) $request->boolean('active', true)]);
            return redirect()->route('payment-methods.index')->with('success', 'Forma de pagamento cadastrada com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar forma de pagamento', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível cadastrar a forma de pagamento.');
        }
    }

    public function edit(PaymentMethod $payment_method)
    {
        return view('app.payment-methods.edit', ['paymentMethod' => $payment_method]);
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $payment_method)
    {
        try {
            $payment_method->update($request->validated() + ['active' => (bool) $request->boolean('active')]);
            return redirect()->route('payment-methods.index')->with('success', 'Forma de pagamento atualizada com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar forma de pagamento', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível atualizar a forma de pagamento.');
        }
    }

    public function destroy(PaymentMethod $payment_method)
    {
        if ($payment_method->sales()->exists()) {
            return back()->with('warning', 'Forma de pagamento vinculada a vendas e não pode ser excluída.');
        }

        try {
            $payment_method->delete();
            return back()->with('success', 'Forma de pagamento excluída com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao excluir forma de pagamento', ['error' => $e->getMessage()]);
            return back()->with('danger', 'Não foi possível excluir a forma de pagamento.');
        }
    }
}
