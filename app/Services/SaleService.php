<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function store(array $data, int $userId): Sale
    {
        return DB::transaction(function () use ($data, $userId) {
            [$items, $subtotal] = $this->buildItems($data['items']);
            $installments = $this->buildInstallments($data['installments'], $subtotal);

            $sale = Sale::create([
                'user_id' => $userId,
                'client_id' => $data['client_id'] ?: null,
                'payment_method_id' => $data['payment_method_id'],
                'sale_date' => $data['sale_date'],
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'installments_count' => count($installments),
                'notes' => $data['notes'] ?? null,
            ]);

            $sale->items()->createMany($items);
            $sale->installments()->createMany($installments);

            return $sale;
        });
    }

    public function update(Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($sale, $data) {
            [$items, $subtotal] = $this->buildItems($data['items']);
            $installments = $this->buildInstallments($data['installments'], $subtotal);

            $sale->update([
                'client_id' => $data['client_id'] ?: null,
                'payment_method_id' => $data['payment_method_id'],
                'sale_date' => $data['sale_date'],
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'installments_count' => count($installments),
                'notes' => $data['notes'] ?? null,
            ]);

            $sale->items()->delete();
            $sale->installments()->delete();
            $sale->items()->createMany($items);
            $sale->installments()->createMany($installments);

            return $sale;
        });
    }

    public function destroy(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $sale->delete();
        });
    }

    private function buildItems(array $items): array
    {
        $subtotal = 0;
        $payload = [];

        foreach ($items as $item) {
            $quantity = round((float) $item['quantity'], 2);
            $unitPrice = round((float) $item['unit_price'], 2);
            $lineTotal = round($quantity * $unitPrice, 2);
            $subtotal += $lineTotal;

            $payload[] = [
                'product_id' => $item['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $lineTotal,
            ];
        }

        return [$payload, round($subtotal, 2)];
    }

    private function buildInstallments(array $installments, float $total): array
    {
        $payload = [];
        $sum = 0;

        foreach ($installments as $installment) {
            $amount = round((float) $installment['amount'], 2);
            $sum += $amount;

            $payload[] = [
                'installment_number' => (int) $installment['installment_number'],
                'due_date' => $installment['due_date'],
                'amount' => $amount,
                'status' => $installment['status'] ?? 'pending',
            ];
        }

        $difference = round($total - $sum, 2);
        if (!empty($payload) && $difference !== 0.0) {
            $lastKey = array_key_last($payload);
            $payload[$lastKey]['amount'] = round($payload[$lastKey]['amount'] + $difference, 2);
            $sum = round($sum + $difference, 2);
        }

        if (round($sum, 2) !== round($total, 2)) {
            throw new \RuntimeException('A soma das parcelas deve ser igual ao total da venda.');
        }

        return $payload;
    }
}
