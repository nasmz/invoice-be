<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusName extends Model
{
    //
    protected $table ='status_name';

    protected $fillable = [
        'name'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'status_id');
    }
}
