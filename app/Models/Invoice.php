<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\StatusName;
use App\Models\InvoiceData;

class Invoice extends Model
{
    //
    protected $table ='invoice';

    protected $fillable = [
        'no',
        'customer_id',
        'invoice_date',
        'total_amount',
        'status_id',
        'is_deleted'
    ];

    public function customer()
    {
        //return $this->belongsTo(RelatedModel::class, 'foreign_key', 'owner_key', 'relation_name');
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function status()
    {
        return $this->belongsTo(StatusName::class, 'status_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function invDetails()
    {
        return $this->hasMany(InvoiceData::class, 'invoice_id');
    }
}
