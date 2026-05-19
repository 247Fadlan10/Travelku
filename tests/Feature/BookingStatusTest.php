<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BookingStatusTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_status_menunggu_ke_selesai_tidak_valid()
{
    $this->assertFalse(
        app(BookingController::class)
            ->canChangeStatus(
                'Menunggu',
                'Selesai'
            )
    );
}
}
