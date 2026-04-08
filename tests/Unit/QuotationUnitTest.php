<?php

namespace Tests\Unit;

use Carbon\Carbon;
use App\Models\Quotation;
use PHPUnit\Framework\TestCase;

class QuotationUnitTest extends TestCase
{
    /**
     * Test Quotation Date format
     */
    public function it_formats_the_date_correctly(): void
    {
        $quote_date = Carbon::parse('2025-06-15');
        $formatted = $quote_date->format('d M Y');

        $this->assertEquals('15 Jun 2025', $formatted);
    }
}
