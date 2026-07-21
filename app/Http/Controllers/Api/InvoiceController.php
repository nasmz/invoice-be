<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceData;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getListInvoice()
    {
        //GettALL
       return Invoice::with([
            'customer',
            'status',
            'invDetails.product',
        ])
       ->where('is_deleted', 0)
       ->paginate(20);
    }

    /**
     * Store a newly created resource in db.
     */
    public function addInvoice(Request $request)
    {
        //store data in invoice table
        $invoice = Invoice:: create([
            'no'=>$request->invoiceNo,
            'customer_id'=>$request->customerId,
            'invoice_date'=>$request->invoiceDate,
            'total_amount'=>$request->totalAmount,
            'status_id'=>$request->statusId,
            'is_deleted'=>0
        ]);

        //store in invoicedata table
        foreach($request->itemDetails as $item){
            InvoiceData::create([
                'invoice_id'=>$invoice->id,
                'product_id'=>$item['productId'],
                'quantity'=>$item['quantity'],
                'unit_price'=>$item['unitPrice'],
                'subtotal'=>$item['subTotal'],
                'is_deleted'=>0
            ]);
        }

        return response()->json([
            'message'=>'Invoice created successfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function getInvoiceById(string $id)
        {
            $invoice = Invoice::with([
            'customer',
            'status',
            'invDetails'
        ])->findOrFail($id);

        return response()->json($invoice);
    }

    /**
     * Update the specified invoice in database.PUT
     */
    public function updateInvoice(Request $request, string $id)
    {
        //
        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'customer_id'=>$request->customerId,
            'invoice_date'=>$request->invoiceDate,
            'total_amount'=>$request->totalAmount,
            'status_id'=>$request->statusId,
            'no'=>$request->invoiceNo,
        ]);

        // update invoiceData
        foreach($request->itemDetails as $item){
            InvoiceData::updateOrCreate(
                [
                    'id'=>$item['id'] ?? null
                ],
                [
                'invoice_id'=>$invoice->id,
                'product_id'=>$item['productId'],
                'quantity'=>$item['quantity'],
                'unit_price'=>$item['unitPrice'],
                'subtotal'=>$item['subTotal']
                ]
            );
        }

        return response()->json([
            'message'=>'Invoice updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function softDelete($id)
    {
        $invoice = Invoice::findOrFail($id);

        //update invoice table
        $invoice->update(['is_deleted' => 1]);

        //update invoicedata table
        InvoiceData::where('invoice_id',$id)->update(['is_deleted' => 1]);
        
        return response()->json([
            'message' => 'Invoice soft deleted successfully'
        ], 200);
    }

    /**
     * Hard Delete invoice
     */
    public function hardDeleteInvoice($id)
    {
        $invoice = Invoice::findOrFail($id);

        InvoiceData::where('invoice_id',$id)->delete();

        $invoice->delete();

        return response()->json([
            'message' => 'Invoice deleted permanently'
        ], 200);
    }

}
