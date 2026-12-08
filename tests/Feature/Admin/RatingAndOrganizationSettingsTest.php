<?php

namespace Tests\Feature\Admin;

use App\Models\AgencyProfile;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RatingAndOrganizationSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('Super Admin'));

        return $admin;
    }

    public function test_admin_can_view_filter_print_and_delete_ratings(): void
    {
        $admin = $this->createAdmin();

        $highRating = Rating::create([
            'rating' => 5,
            'comment' => 'Pelayanan informasi publik sangat membantu.',
            'page_url' => 'https://example.test/berita',
            'ip_address' => '127.0.0.1',
        ]);

        $lowRating = Rating::create([
            'rating' => 2,
            'comment' => 'Perlu peningkatan kecepatan akses halaman.',
            'page_url' => 'https://example.test/agenda',
            'ip_address' => '127.0.0.2',
        ]);

        // Index displays both ratings and summary
        $this->actingAs($admin)
            ->get(route('admin.ratings.index'))
            ->assertOk()
            ->assertSee('Hasil Rating Masyarakat')
            ->assertSee($highRating->comment)
            ->assertSee($lowRating->comment)
            ->assertSee('3.50');

        // Filter by 5 stars only
        $this->actingAs($admin)
            ->get(route('admin.ratings.index', ['rating' => 5]))
            ->assertOk()
            ->assertSee($highRating->comment)
            ->assertDontSee($lowRating->comment);

        // Print view renders report with filter applied
        $this->actingAs($admin)
            ->get(route('admin.ratings.print', ['rating' => 5]))
            ->assertOk()
            ->assertSee('Laporan Hasil Rating')
            ->assertSee($highRating->comment)
            ->assertDontSee($lowRating->comment);

        // Delete a rating
        $this->actingAs($admin)
            ->delete(route('admin.ratings.destroy', $lowRating))
            ->assertRedirect(route('admin.ratings.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('ratings', ['id' => $lowRating->id]);
    }

    public function test_admin_can_update_and_reset_organization_structure_image(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'local']);

        $admin = $this->createAdmin();

        $orgImage = UploadedFile::fake()->image('struktur.png', 1200, 800);

        $this->actingAs($admin)
            ->get(route('admin.organization_settings.index'))
            ->assertOk()
            ->assertSee('Pengaturan Struktur Organisasi')
            ->assertDontSee('Identitas Pimpinan Organisasi');

        $this->actingAs($admin)
            ->put(route('admin.organization_settings.update'), [
                'org_structure_image' => $orgImage,
            ])
            ->assertRedirect(route('admin.organization_settings.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $savedOrgKey = AgencyProfile::getValue(AgencyProfile::KEY_ORG_STRUCTURE_IMAGE);

        $this->assertNotNull($savedOrgKey);
        Storage::disk('public')->assertExists($savedOrgKey);

        // Media endpoint authorizes and resolves the uploaded agency_profiles image
        $this->getJson(\App\Support\Media::url($savedOrgKey) . '?resolve=1')
            ->assertOk()
            ->assertJsonPath('url', \App\Support\Media::url($savedOrgKey));

        // Public Halprofil page renders updated org chart image without duplicate Pimpinan card
        $this->get('/Halprofil')
            ->assertOk()
            ->assertSee(\App\Support\Media::url($savedOrgKey), false)
            ->assertDontSee('Pimpinan Organisasi');

        // Admin dashboard renders rating summary and shortcut link
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rating Masyarakat')
            ->assertSee('Ubah Struktur Organisasi');

        // Removing custom image cleans up storage and reverts org chart to default asset
        $this->actingAs($admin)
            ->put(route('admin.organization_settings.update'), [
                'remove_org_structure_image' => '1',
            ])
            ->assertRedirect(route('admin.organization_settings.index'));

        Storage::disk('public')->assertMissing($savedOrgKey);
        $this->get('/Halprofil')
            ->assertOk()
            ->assertSee(asset('images/strukturOrganisasi.png'), false);
    }

    public function test_guests_cannot_access_admin_ratings_or_organization_settings(): void
    {
        $this->get(route('admin.ratings.index'))->assertRedirect();
        $this->get(route('admin.ratings.print'))->assertRedirect();
        $this->get(route('admin.organization_settings.index'))->assertRedirect();
    }
}
