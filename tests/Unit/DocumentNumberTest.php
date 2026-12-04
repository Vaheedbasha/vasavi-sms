<?php

namespace Tests\Unit;

use App\Enums\TransactionType;
use App\Services\DocumentNumberService;
use Carbon\Carbon;
use Tests\TestCase;

class DocumentNumberTest extends TestCase
{
    private DocumentNumberService $numbers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->numbers = new DocumentNumberService;
    }

    public function test_it_formats_type_financial_year_and_padded_sequence(): void
    {
        $this->assertSame(
            'INWARD/2026-27/0001',
            $this->numbers->format(TransactionType::Inward, 1, Carbon::parse('2026-04-01')),
        );
    }

    public function test_sequence_is_padded_to_four_digits_and_not_truncated(): void
    {
        $this->assertSame(
            'OUTWARD/2026-27/0042',
            $this->numbers->format(TransactionType::Outward, 42, Carbon::parse('2026-08-15')),
        );

        $this->assertSame(
            'OUTWARD/2026-27/12345',
            $this->numbers->format(TransactionType::Outward, 12345, Carbon::parse('2026-08-15')),
        );
    }

    public function test_financial_year_runs_from_april_to_march(): void
    {
        $this->assertSame('2026-27', $this->numbers->financialYear(Carbon::parse('2026-04-01')));
        $this->assertSame('2026-27', $this->numbers->financialYear(Carbon::parse('2027-03-31')));
        $this->assertSame('2027-28', $this->numbers->financialYear(Carbon::parse('2027-04-01')));
        $this->assertSame('2025-26', $this->numbers->financialYear(Carbon::parse('2026-03-31')));
    }

    public function test_each_transaction_type_uses_its_own_token(): void
    {
        $date = Carbon::parse('2026-12-05');

        $this->assertSame('DEPT_RETURN/2026-27/0007', $this->numbers->format(TransactionType::DeptReturn, 7, $date));
        $this->assertSame('SUPPLIER_RETURN/2026-27/0007', $this->numbers->format(TransactionType::SupplierReturn, 7, $date));
        $this->assertSame('OPENING/2026-27/0001', $this->numbers->format(TransactionType::Opening, 1, $date));
    }
}
