<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Customer;
use App\Models\Products;
use App\Models\StatusName;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;
  
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * CREATE NEW INVOICE
     */
    public function test_create_invoice()
    {
        // Create customer
        $customer = Customer::create([
            'name' => 'Ahmad',
            'home_address' => 'Melaka',
            'work_address' => 'Petaling Jaya',
            'phone_no' => '0123456789',
            'email' => 'ah19@test.com'
        ]);

        // Create product
        $product = Products::create([
            'name' => 'Laptop',
            'unit_price' => 50,
            'quantity_stock' => 100
        ]);

        // Create status
        $status = StatusName::create([
            'name' => 'Pending'
        ]);

        // Call API
        $response = $this->post('/api/invoices', [
            "invoiceNo" => "INV0001",
            "customerId" => $customer->id,
            "invoiceDate" => "2026-07-21",
            "totalAmount" => 100,
            "statusId" => $status->id,
            "itemDetails" => [
                [
                    "productId" => $product->id,
                    "quantity" => 2,
                    "unitPrice" => 50,
                    "subTotal" => 100
                ]
            ]
        ]);

        $response->assertStatus(200);

        $response->assertJson([
            "message" => "Invoice created successfully"
        ]);

        // Verify database
       $this->assertDatabaseHas('invoice', [
            'no' => 'INV0001',
            'customer_id' => $customer->id,
            'status_id' => $status->id
        ]);

        $this->assertDatabaseHas('invoice_data', [
            'product_id' => $product->id,
            'quantity' => 2
        ]);
    }
}
