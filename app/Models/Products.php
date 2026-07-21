<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table ='product';

    protected $fillable = [
        'name',
        'unit_price',
        'quantity_stock'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'product_id');
    }
}
