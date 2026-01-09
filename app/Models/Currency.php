<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    /** @use HasFactory<\Database\Factories\CurrencyFactory> */
    use HasFactory;
     protected $fillable = ['name', 'symbol', 'exchange_rate'];

     public function productPrices()
    {
        return $this->hasMany(ProductPrice::class);
    }
}
