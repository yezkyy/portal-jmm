<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalTest extends TestCase
{
    public function test_portal_homepage_renders_branding_and_all_applications(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Portal Aplikasi JMM');
        $response->assertSee('PT Jaya Mukti Mandiri');
        $response->assertSee('Selamat Datang di Ruang Kerja Digital JMM');
        $response->assertSee('Pilih aplikasi di bawah untuk memulai.');
        $response->assertDontSee('Direktori Portal');
        $response->assertSee('target="_blank"', false);
        $response->assertSee('rel="noopener noreferrer"', false);

        foreach (config('portal.applications') as $application) {
            $response->assertSee($application['name']);
            $response->assertSee($application['url'], false);
            $response->assertSee($application['description']);
            $response->assertSee($application['category']);
            $response->assertSee($application['host']);
            $response->assertSee($application['image'], false);
        }
    }
}
