<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description', 'price', 'active'];

    protected $casts = ['active' => 'boolean', 'price' => 'decimal:2'];

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
