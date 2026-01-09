<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    /** @use HasFactory<\Database\Factories\ProductPriceFactory> */
    use HasFactory;
     protected $fillable = ['product_id', 'currency_id', 'price'];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
