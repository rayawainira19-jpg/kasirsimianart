<?php

namespace Tests\\Feature;

use Tests\\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_utama_menampilkan_beranda_umkm_tanpa_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('beranda')
            ->assertSee('SIMIAN ART DIGITAL PRINTING');
    }

    public function test_halaman_profil_umkm_dapat_diakses_tanpa_login(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertViewIs('profil')
            ->assertSee('Profil Usaha');
    }

    public function test_dashboard_tetap_memerlukan_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
