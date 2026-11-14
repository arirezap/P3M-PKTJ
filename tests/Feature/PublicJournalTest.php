<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicJournalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_jurnal_route_redirects_to_default_url(): void
    {
        $response = $this->get(route('jurnal'));

        $response->assertStatus(302);
        $response->assertRedirect('https://ktj.pktj.ac.id/');
    }

    public function test_public_jurnal_route_redirects_to_custom_url_when_updated_by_admin(): void
    {
        Setting::set('navbar_jurnal_url', 'https://ktj.pktj.ac.id/index.php/ktj/issue/current');

        $response = $this->get(route('jurnal'));

        $response->assertStatus(302);
        $response->assertRedirect('https://ktj.pktj.ac.id/index.php/ktj/issue/current');
    }

    public function test_navbar_and_footer_contain_configured_jurnal_link(): void
    {
        Setting::set('navbar_jurnal_label', 'Jurnal Ilmiah Transportasi', 'navigation');
        Setting::set('navbar_jurnal_url', 'https://ktj.pktj.ac.id/index.php/ktj', 'navigation');

        $response = $this->get(route('beranda'));

        $response->assertStatus(200);
        $response->assertSee('Jurnal Ilmiah Transportasi');
        $response->assertSee('https://ktj.pktj.ac.id/index.php/ktj');
        $response->assertSee('target="_blank"', false);
    }

    public function test_admin_can_update_jurnal_settings_via_cms(): void
    {
        $admin = User::where('role', 'admin')->first();

        $currentSettings = Setting::getNavigationSettings();

        $payload = array_merge($currentSettings, [
            'navbar_jurnal_label' => 'Jurnal Berkala PKTJ',
            'navbar_jurnal_url' => 'https://ktj.pktj.ac.id/index.php/ktj/archive',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.settings.header-footer.update'), $payload);

        $response->assertRedirect(route('admin.settings.header-footer'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'navbar_jurnal_label',
            'value' => 'Jurnal Berkala PKTJ',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'navbar_jurnal_url',
            'value' => 'https://ktj.pktj.ac.id/index.php/ktj/archive',
        ]);

        // Verifikasi rute publik /jurnal langsung mengarah ke URL baru
        $jurnalResponse = $this->get(route('jurnal'));
        $jurnalResponse->assertStatus(302);
        $jurnalResponse->assertRedirect('https://ktj.pktj.ac.id/index.php/ktj/archive');
    }
}
