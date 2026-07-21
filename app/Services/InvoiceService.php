<?php

namespace App\Services;

use App\Models\Invoice;

class InvoiceService
{
    public function getAll()
    {
        return Invoice::all();
    }

    public function getById($id)
    {
        return Invoice::findOrFail($id);
    }

    public function create(array $data)
    {
        return Invoice::create($data);
    }

    public function update($id, array $data)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->update($data);

        return $invoice;
    }

    public function delete($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return true;
    }
}