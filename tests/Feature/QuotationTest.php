<?php

// namespace Tests\Feature;

// use App\Models\Agency;
// use App\Models\Quotation;
// use App\Models\Type;
// use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\WithFaker;
// use Tests\TestCase;

// class QuotationTest extends TestCase
// {
//     use RefreshDatabase, WithFaker;

//     public function test_quotation_is_created()
//     {
//         $agency = Agency::factory()->create();
//         $type = Type::factory()->create();

//         $response = $this->post(route('quotation.store'), [
//             'agency_id' => $agency->id,
//             'type_id' => $type->id,
//             'quote_title' => 'Test quotation title',
//             'quote_type' => 'Standard',
//             'quote_date' => now()->format('d-m-Y'),
//             'quote_agencies' => 'Test Agency',
//             'quote_pic' => 'Test PIC',
//             'quote_status' => 'Baharu',
//         ]);

//         // $response->assertStatus(302); // Assuming a redirect after creation
//         // $this->assertDatabaseHas('quotations', [
//         //     'agency_id' => $agency->id,
//         //     'type_id' => $type->id,
//         //     'quote_title' => 'Test quotation title',
//         //     'quote_type' => 'Standard',
//         // ]);

//         $response->assertRedirect();
//         $response->assertSessionHasNoErrors();

//         $this->assertDatabaseHas('quotations', [
//             'quote_title' => 'Test quotation title',
//         ]);
//     }
// }
