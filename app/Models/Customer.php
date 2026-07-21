<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table ='customer';

    protected $fillable = [
        'name',
        'home_address',
        'work_address',
        'phone_no',
        'email'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'customer_id', 'id');
    }
}
