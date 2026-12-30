
<?php

use App\Models\Activity;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityDonationVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createDonationScenario(): array
    {
        $communityUser = User::factory()->create([
            'peran' => 'community',
        ]);

        $community = $communityUser->community()->create([
            'nama_community' => 'Komunitas Peduli',
        ]);

        $activity = Activity::create([
            'community_id' => $community->id,
            'title' => 'Bantuan Sosial',
        ]);

        $donor = User::factory()->create([
            'peran' => 'user',
        ]);

        $donation = Donation::create([
            'activity_id' => $activity->id,
            'user_id' => $donor->id,
            'amount' => 100000,
            'proof_path' => 'donations/bukti-transfer.jpg',
            'status' => 'menunggu_pemeriksaan',
        ]);

        return [
            'communityUser' => $communityUser,
            'activity' => $activity,
            'donor' => $donor,
            'donation' => $donation,
        ];
    }

    public function test_community_can_accept_donation(): void
    {
        $scenario = $this->createDonationScenario();

        $response = $this->actingAs($scenario['communityUser'])
            ->post(
                route('community.donations.verify', $scenario['donation']->id),
                ['decision' => 'diterima']
            );

        $response->assertRedirect(
            route('community.donations.index', $scenario['activity']->id)
        );

        $this->assertDatabaseHas('donations', [
            'id' => $scenario['donation']->id,
            'status' => 'diterima',
            'reviewed_by' => $scenario['communityUser']->id,
        ]);

        $this->assertNotNull(
            $scenario['donation']->fresh()->reviewed_at
        );
    }

    public function test_community_can_reject_donation_with_reason(): void
    {
        $scenario = $this->createDonationScenario();

        $response = $this->actingAs($scenario['communityUser'])
            ->post(
                route('community.donations.verify', $scenario['donation']->id),
                [
                    'decision' => 'ditolak',
                    'review_note' => 'Bukti transfer tidak valid.',
                ]
            );

        $response->assertRedirect(
            route('community.donations.index', $scenario['activity']->id)
        );

        $this->assertDatabaseHas('donations', [
            'id' => $scenario['donation']->id,
            'status' => 'ditolak',
            'review_note' => 'Bukti transfer tidak valid.',
            'reviewed_by' => $scenario['communityUser']->id,
        ]);
    }

    public function test_community_cannot_review_another_community_donation(): void
    {
        $scenario = $this->createDonationScenario();

        $anotherCommunityUser = User::factory()->create([
            'peran' => 'community',
        ]);

        $anotherCommunityUser->community()->create([
            'nama_community' => 'Komunitas Lain',
        ]);

        $this->actingAs($anotherCommunityUser)
            ->post(
                route('community.donations.verify', $scenario['donation']->id),
                ['decision' => 'diterima']
            )
            ->assertNotFound();

        $this->assertDatabaseHas('donations', [
            'id' => $scenario['donation']->id,
            'status' => 'menunggu_pemeriksaan',
        ]);
    }

    public function test_already_reviewed_donation_cannot_be_reviewed_again(): void
    {
        $scenario = $this->createDonationScenario();

        $scenario['donation']->update([
            'status' => 'diterima',
            'reviewed_by' => $scenario['communityUser']->id,
            'reviewed_at' => now(),
        ]);

        $this->actingAs($scenario['communityUser'])
            ->post(
                route('community.donations.verify', $scenario['donation']->id),
                [
                    'decision' => 'ditolak',
                    'review_note' => 'Percobaan pemeriksaan ulang.',
                ]
            )
            ->assertNotFound();

        $this->assertDatabaseHas('donations', [
            'id' => $scenario['donation']->id,
            'status' => 'diterima',
        ]);
    }

    public function test_rejection_requires_a_review_note(): void
    {
        $scenario = $this->createDonationScenario();

        $response = $this->actingAs($scenario['communityUser'])
            ->post(
                route('community.donations.verify', $scenario['donation']->id),
                ['decision' => 'ditolak']
            );

        $response->assertSessionHasErrors('review_note');

        $this->assertDatabaseHas('donations', [
            'id' => $scenario['donation']->id,
            'status' => 'menunggu_pemeriksaan',
        ]);
    }
}
