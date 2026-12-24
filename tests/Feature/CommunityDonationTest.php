<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Community;
use App\Models\Donation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityDonationTest extends TestCase
{
    use RefreshDatabase;

    private function createCommunityWithActivity(array $activityOverrides = []): array
    {
        $communityUser = User::factory()->create(['role' => 'community']);
        $community = Community::create([
            'user_id' => $communityUser->id,
            'nama_community' => 'Komunitas '.$communityUser->name,
            'status_verifikasi' => 'verified',
        ]);
        $category = Category::firstOrCreate(['nama_kategori' => 'Sosial & Kemanusiaan']);

        $activity = Activity::create(array_merge([
            'community_id' => $community->id,
            'kategori_id' => $category->id,
            'judul' => 'Aksi Donasi Pendidikan',
            'deskripsi' => 'Bantuan perlengkapan belajar anak.',
            'lokasi' => 'Bandung',
            'tanggal_mulai' => now()->addDays(7),
            'tanggal_selesai' => now()->addDays(8),
            'kuota_relawan' => 25,
            'donasi_aktif' => true,
            'target_donasi' => 1000000,
            'tujuan_donasi' => 'Pembelian buku dan alat tulis.',
            'nama_bank' => 'Bank Mandiri',
            'nomor_rekening' => '1370009998881',
            'nama_pemilik_rekening' => 'Komunitas Peduli',
            'status_aktivitas' => 'dipublikasikan',
        ], $activityOverrides));

        return [$communityUser, $community, $activity];
    }

    private function createDonation(
        Activity $activity,
        int $amount,
        string $status = 'menunggu_pemeriksaan',
        ?User $donor = null,
        ?string $proofPath = 'donations/dummy-proof.png',
        ?string $reviewNote = null,
        ?Carbon $createdAt = null
    ): Donation {
        $donor ??= User::factory()->create(['role' => 'user']);

        $donation = Donation::create([
            'activity_id' => $activity->id,
            'user_id' => $donor->id,
            'amount' => $amount,
            'proof_path' => $proofPath ?? 'donations/dummy-proof.png',
            'status' => $status,
            'review_note' => $reviewNote,
        ]);

        if ($createdAt) {
            $donation->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();
        }

        return $donation->fresh();
    }

    public function test_community_can_view_incoming_donations_for_own_activity_and_dashboard_link(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity();
        $donor = User::factory()->create(['name' => 'Rina Relawan', 'role' => 'user']);
        $this->createDonation($activity, 500000, 'diterima', $donor);

        // Verify dashboard link "Cek Donasi Masuk" exists and points to community.donations.index
        $this->actingAs($communityUser)
            ->get(route('community.my-activities'))
            ->assertOk()
            ->assertSee('Cek Donasi Masuk (1)')
            ->assertSee(route('community.donations.index', $activity), false);

        // Verify donations index page renders properly
        $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity))
            ->assertOk()
            ->assertSee($activity->judul)
            ->assertSee('Donasi Masuk')
            ->assertSee('Rina Relawan')
            ->assertSee(route('community.my-activities'), false);
    }

    public function test_transaction_details_rupiah_format_timestamp_ordering_and_no_us19_verify_form(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity(['target_donasi' => 1000000]);
        $donorOld = User::factory()->create(['name' => 'Donatur Lama', 'role' => 'user']);
        $donorNew = User::factory()->create(['name' => 'Donatur Baru', 'role' => 'user']);

        $olderTime = Carbon::create(2026, 12, 20, 9, 15);
        $newerTime = Carbon::create(2026, 12, 21, 14, 45);

        $older = $this->createDonation($activity, 250000, 'diterima', $donorOld, 'donations/old.png', null, $olderTime);
        $newer = $this->createDonation($activity, 500000, 'menunggu_pemeriksaan', $donorNew, 'donations/new.png', null, $newerTime);

        $response = $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity));

        $response->assertOk()
            ->assertSee('Rp 250.000')
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 1.000.000')
            ->assertSee('20 Dec 2026, 09:15')
            ->assertSee('21 Dec 2026, 14:45')
            ->assertSee(route('community.donations.proof', $older->id), false)
            ->assertSee(route('community.donations.proof', $newer->id), false)
            ->assertSeeInOrder(['Donatur Baru', 'Donatur Lama'])
            ->assertDontSee('Terima donasi');
    }

    public function test_owner_community_can_access_transfer_proof_via_authorized_route(): void
    {
        Storage::fake('local');
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        Storage::disk('local')->put('donations/bukti-sah.png', $tinyPng);

        [$communityUser, , $activity] = $this->createCommunityWithActivity();
        $donation = $this->createDonation($activity, 300000, 'menunggu_pemeriksaan', null, 'donations/bukti-sah.png');

        $response = $this->actingAs($communityUser)
            ->get(route('community.donations.proof', $donation->id));

        $response->assertOk();
        $this->assertNotEmpty($response->getFile()->getSize());
    }

    public function test_missing_proof_file_returns_not_found(): void
    {
        Storage::fake('local');
        [$communityUser, , $activity] = $this->createCommunityWithActivity();
        $donation = $this->createDonation($activity, 300000, 'menunggu_pemeriksaan', null, 'donations/tidak-ada.png');

        $this->actingAs($communityUser)
            ->get(route('community.donations.proof', $donation->id))
            ->assertNotFound();
    }

    public function test_all_three_transaction_statuses_are_displayed(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 100000, 'menunggu_pemeriksaan');
        $this->createDonation($activity, 200000, 'diterima');
        $this->createDonation($activity, 300000, 'ditolak', null, 'donations/reject.png', 'Nominal tidak sesuai mutasi.');

        $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity))
            ->assertOk()
            ->assertSee('Menunggu pemeriksaan')
            ->assertSee('Diterima')
            ->assertSee('Ditolak')
            ->assertSee('Catatan: Nominal tidak sesuai mutasi.');
    }

    public function test_activity_without_donations_displays_empty_state(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity(['target_donasi' => 1000000]);

        $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity))
            ->assertOk()
            ->assertSee('Belum ada donasi masuk')
            ->assertSee('Bukti transfer yang dikirim relawan akan muncul di sini.')
            ->assertSee('Rp 0')
            ->assertSee('0%');
    }

    public function test_other_community_cannot_view_another_community_donations(): void
    {
        [, , $activityA] = $this->createCommunityWithActivity(['judul' => 'Aktivitas Rahasia A']);
        [$communityUserB] = $this->createCommunityWithActivity(['judul' => 'Aktivitas B']);
        $this->createDonation($activityA, 500000, 'diterima');

        $this->actingAs($communityUserB)
            ->get(route('community.donations.index', $activityA))
            ->assertNotFound();
    }

    public function test_other_community_cannot_access_another_community_transfer_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('donations/private-proof.png', 'dummy-image-bytes');

        [, , $activityA] = $this->createCommunityWithActivity();
        [$communityUserB] = $this->createCommunityWithActivity();
        $donationA = $this->createDonation($activityA, 500000, 'diterima', null, 'donations/private-proof.png');

        $this->actingAs($communityUserB)
            ->get(route('community.donations.proof', $donationA->id))
            ->assertNotFound();
    }

    public function test_regular_user_role_cannot_access_community_donations_or_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('donations/user-blocked.png', 'dummy-image-bytes');

        [, , $activity] = $this->createCommunityWithActivity();
        $donation = $this->createDonation($activity, 400000, 'diterima', null, 'donations/user-blocked.png');
        $volunteer = User::factory()->create(['role' => 'user']);

        $this->actingAs($volunteer)
            ->get(route('community.donations.index', $activity))
            ->assertForbidden();

        $this->actingAs($volunteer)
            ->get(route('community.donations.proof', $donation->id))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_donations_and_proof(): void
    {
        [, , $activity] = $this->createCommunityWithActivity();
        $donation = $this->createDonation($activity, 400000, 'diterima');

        $this->get(route('community.donations.index', $activity))
            ->assertRedirect(route('login'));

        $this->get(route('community.donations.proof', $donation->id))
            ->assertRedirect(route('login'));
    }

    public function test_total_donasi_and_progress_only_count_accepted_donations(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity(['target_donasi' => 1000000]);
        $this->createDonation($activity, 400000, 'diterima');
        $this->createDonation($activity, 300000, 'menunggu_pemeriksaan');
        $this->createDonation($activity, 500000, 'ditolak');

        $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity))
            ->assertOk()
            ->assertViewHas('totalDonasi', 400000)
            ->assertViewHas('persenDonasi', 40)
            ->assertSee('Rp 400.000')
            ->assertSee('40%')
            ->assertSee('aria-valuenow="40"', false);
    }

    public function test_pagination_splits_more_than_twelve_donations(): void
    {
        [$communityUser, , $activity] = $this->createCommunityWithActivity(['target_donasi' => 5000000]);
        for ($i = 1; $i <= 14; $i++) {
            $donor = User::factory()->create(['name' => "Donatur {$i}", 'role' => 'user']);
            $this->createDonation($activity, 100000, 'diterima', $donor, 'donations/p.png', null, now()->subMinutes(20 - $i));
        }

        $page1 = $this->actingAs($communityUser)
            ->get(route('community.donations.index', $activity));
        $page1->assertOk();
        $this->assertCount(12, $page1->viewData('donations'));

        $page2 = $this->actingAs($communityUser)
            ->get(route('community.donations.index', ['activityId' => $activity->id, 'page' => 2]));
        $page2->assertOk();
        $this->assertCount(2, $page2->viewData('donations'));
    }
}
