<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Community;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationProgressTest extends TestCase
{
    use RefreshDatabase;

    private function createActivity(array $overrides = []): Activity
    {
        $communityUser = User::factory()->create(['role' => 'community']);
        $community = Community::create([
            'user_id' => $communityUser->id,
            'nama_community' => 'Komunitas Peduli',
            'status_verifikasi' => 'verified',
        ]);
        $category = Category::firstOrCreate(['nama_kategori' => 'Lingkungan']);

        return Activity::create(array_merge([
            'community_id' => $community->id,
            'kategori_id' => $category->id,
            'judul' => 'Aksi Penghijauan',
            'deskripsi' => 'Penanaman pohon bersama relawan.',
            'lokasi' => 'Taman Kota',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(6),
            'kuota_relawan' => 20,
            'donasi_aktif' => true,
            'target_donasi' => 1000000,
            'tujuan_donasi' => 'Pembelian 500 bibit pohon dan alat tanam.',
            'nama_bank' => 'Bank Mandiri',
            'nomor_rekening' => '1234567890',
            'nama_pemilik_rekening' => 'Yayasan Peduli Bumi',
            'status_aktivitas' => 'dipublikasikan',
        ], $overrides));
    }

    private function createDonation(Activity $activity, int $amount, string $status = 'diterima'): Donation
    {
        $donor = User::factory()->create(['role' => 'user']);

        return Donation::create([
            'activity_id' => $activity->id,
            'user_id' => $donor->id,
            'amount' => $amount,
            'proof_path' => 'donations/bukti-transfer.jpg',
            'status' => $status,
        ]);
    }

    public function test_active_donation_displays_all_required_information(): void
    {
        $activity = $this->createActivity();

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertSee('Donasi terkumpul')
            ->assertSee('Rp 0')
            ->assertSee('Rp 1.000.000')
            ->assertSee('0%')
            ->assertSee('role="progressbar"', false)
            ->assertSee('aria-valuenow="0"', false)
            ->assertSee('width: 0%', false)
            ->assertSee('Pembelian 500 bibit pohon dan alat tanam.')
            ->assertSee('Bank Mandiri · 1234567890')
            ->assertSee('a.n. Yayasan Peduli Bumi');
    }

    public function test_inactive_donation_does_not_display_donation_section(): void
    {
        $activity = $this->createActivity(['donasi_aktif' => false]);

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertDontSee('Donasi terkumpul')
            ->assertDontSee('role="progressbar"', false)
            ->assertDontSee('Bank Mandiri · 1234567890');
    }

    public function test_completed_activity_does_not_display_donation_section(): void
    {
        $activity = $this->createActivity([
            'donasi_aktif' => true,
            'status_aktivitas' => 'selesai',
        ]);

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertDontSee('Donasi terkumpul')
            ->assertDontSee('role="progressbar"', false)
            ->assertDontSee('Bank Mandiri · 1234567890');
    }

    public function test_no_donations_results_in_zero_percent(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 0)
            ->assertViewHas('persenDonasi', 0)
            ->assertSee('Rp 0')
            ->assertSee('0%')
            ->assertSee('width: 0%', false);
    }

    public function test_half_of_target_results_in_fifty_percent(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 500000, 'diterima');

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 500000)
            ->assertViewHas('persenDonasi', 50)
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 1.000.000')
            ->assertSee('50%')
            ->assertSee('aria-valuenow="50"', false)
            ->assertSee('width: 50%', false);
    }

    public function test_exact_target_reached_results_in_one_hundred_percent(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 1000000, 'diterima');

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 1000000)
            ->assertViewHas('persenDonasi', 100)
            ->assertSee('Rp 1.000.000')
            ->assertSee('100%')
            ->assertSee('aria-valuenow="100"', false)
            ->assertSee('width: 100%', false);
    }

    public function test_donations_exceeding_target_cap_progress_at_one_hundred_percent(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 1500000, 'diterima');

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 1500000)
            ->assertViewHas('persenDonasi', 100)
            ->assertSee('Rp 1.500.000')
            ->assertSee('100%')
            ->assertSee('aria-valuenow="100"', false)
            ->assertSee('width: 100%', false)
            ->assertDontSee('150%');
    }

    public function test_rejected_donations_are_excluded_from_progress(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 300000, 'diterima');
        $this->createDonation($activity, 700000, 'ditolak');

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 300000)
            ->assertViewHas('persenDonasi', 30)
            ->assertSee('Rp 300.000')
            ->assertSee('30%');
    }

    public function test_pending_donations_are_excluded_from_progress(): void
    {
        $activity = $this->createActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 250000, 'diterima');
        $this->createDonation($activity, 500000, 'menunggu_pemeriksaan');

        $response = $this->get(route('activities.show', $activity));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 250000)
            ->assertViewHas('persenDonasi', 25)
            ->assertSee('Rp 250.000')
            ->assertSee('25%');
    }

    public function test_donations_from_other_activities_are_excluded(): void
    {
        $activityA = $this->createActivity(['judul' => 'Aktivitas A', 'target_donasi' => 1000000]);
        $activityB = $this->createActivity(['judul' => 'Aktivitas B', 'target_donasi' => 1000000]);

        $this->createDonation($activityA, 200000, 'diterima');
        $this->createDonation($activityB, 800000, 'diterima');

        $response = $this->get(route('activities.show', $activityA));

        $response->assertOk()
            ->assertViewHas('totalDonasi', 200000)
            ->assertViewHas('persenDonasi', 20)
            ->assertSee('Rp 200.000')
            ->assertSee('20%');
    }

    public function test_zero_and_null_targets_do_not_cause_errors(): void
    {
        $zeroTargetActivity = $this->createActivity(['target_donasi' => 0]);
        $this->createDonation($zeroTargetActivity, 500000, 'diterima');

        $this->get(route('activities.show', $zeroTargetActivity))
            ->assertOk()
            ->assertViewHas('totalDonasi', 500000)
            ->assertViewHas('persenDonasi', 0)
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 0')
            ->assertSee('0%');

        $nullTargetActivity = $this->createActivity(['target_donasi' => null]);
        $this->createDonation($nullTargetActivity, 500000, 'diterima');

        $this->get(route('activities.show', $nullTargetActivity))
            ->assertOk()
            ->assertViewHas('totalDonasi', 500000)
            ->assertViewHas('persenDonasi', 0)
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 0')
            ->assertSee('0%');
    }
}
