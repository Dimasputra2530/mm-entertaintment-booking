<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutTest extends TestCase
{
    public function test_homepage_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MM Entertainment');
        $response->assertSee('Discover Spaces That Feel Like Home');
        $response->assertSee('Lihat Katalog Ruangan Sekarang');
        $response->assertSee('Booking Now');
    }
}

