<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_invoice_create(): void
    {
        $response = $this->post(route('invoice.store'), [
            'invoice_no' => 'INV-001',
            'invoice_title' => 'Test Invoice Title',
            'invoice_type' => 'Standard',
            'invoice_agencies' => 'Test Agency',
            'invoice_date' => now()->format('d-m-Y'),
            'invoice_amount' => 1000.00,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('invoices', [
            'invoice_no' => 'INV-001',
        ]);
    }
}
