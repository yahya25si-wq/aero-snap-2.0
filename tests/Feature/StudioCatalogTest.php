<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([PlanSeeder::class, CatalogSeeder::class]);
    }

    private function subscribe(User $user, string $planName): void
    {
        $plan = Plan::where('name', $planName)->firstOrFail();
        $tx = Transaction::create(['user_id' => $user->id, 'plan_id' => $plan->id, 'amount' => $plan->price, 'payment_method' => 'Transfer Bank', 'status' => 'paid']);
        Subscription::create(['user_id' => $user->id, 'plan_id' => $plan->id, 'transaction_id' => $tx->id, 'starts_at' => now()->subDay(), 'ends_at' => now()->addDays(29), 'status' => 'active']);
    }

    public function test_landing_and_studio_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('Punya Cerita.');
        $this->get('/photobooth')->assertOk()->assertSee('studio-root', false);
    }

    public function test_guest_catalog_withholds_locked_assets(): void
    {
        $data = $this->getJson('/studio/catalog')->assertOk()->json();

        $this->assertSame('free', $data['tier']);
        $gold = collect($data['frames'])->firstWhere('slug', 'premium-gold');
        $this->assertTrue($gold['locked']);
        $this->assertNull($gold['config']);
        $crown = collect($data['stickers'])->firstWhere('slug', 'crown');
        $this->assertNull($crown['svg']);
        $this->assertNotNull(collect($data['frames'])->firstWhere('slug', 'blue-classic')['config']);
        $this->assertGreaterThanOrEqual(15, count($data['layouts']));
        $this->assertGreaterThanOrEqual(30, count($data['frames']));
        $this->assertGreaterThanOrEqual(30, count($data['stickers']));
    }

    public function test_premium_user_receives_everything(): void
    {
        $user = User::factory()->create();
        $this->subscribe($user, 'Premium');

        $data = $this->actingAs($user)->getJson('/studio/catalog')->json();
        $this->assertSame('premium', $data['tier']);
        $this->assertNotNull(collect($data['frames'])->firstWhere('slug', 'premium-gold')['config']);
    }

    public function test_expired_subscription_falls_back_to_free(): void
    {
        $user = User::factory()->create();
        $this->subscribe($user, 'Premium');
        Subscription::query()->update(['ends_at' => now()->subHour()]);

        $this->assertSame(0, $user->fresh()->tierRank());
    }

    public function test_export_is_rejected_for_locked_items_and_allowed_when_entitled(): void
    {
        $payload = ['layout' => '4-grid', 'frame' => 'premium-gold', 'filter' => 'original', 'stickers' => ['crown'], 'format' => 'png', 'quality' => 'standard'];

        $this->postJson('/studio/export', $payload)->assertForbidden()->assertJsonPath('required', 'premium');

        $user = User::factory()->create();
        $this->subscribe($user, 'Premium');
        $this->actingAs($user)->postJson('/studio/export', $payload)->assertOk();
    }

    public function test_locked_editor_feature_and_quality_are_enforced(): void
    {
        $base = ['layout' => '4-grid', 'frame' => 'blue-classic', 'format' => 'png'];
        $this->postJson('/studio/export', $base + ['quality' => 'ultra'])->assertForbidden();
        $this->postJson('/studio/export', $base + ['quality' => 'standard', 'features' => ['temperature' => '1']])->assertForbidden();
        $this->postJson('/studio/export', $base + ['quality' => 'standard', 'features' => ['temperature' => '0']])->assertOk();
    }

    public function test_photos_are_private_to_their_owner(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $res = $this->actingAs($owner)->post('/studio/photos', [
            'image' => \Illuminate\Http\UploadedFile::fake()->image('p.png', 200, 300), 'layout' => '4-grid', 'frame' => 'blue-classic',
            'filter' => 'original', 'format' => 'png', 'quality' => 'standard', 'photo_count' => 4,
        ], ['Accept' => 'application/json'])->assertCreated();

        $id = $res->json('id');
        $this->actingAs($owner)->get("/studio/photos/$id")->assertOk();
        $this->actingAs($other)->get("/studio/photos/$id")->assertNotFound();
        $this->actingAs($other)->deleteJson("/studio/photos/$id")->assertNotFound();
        auth()->logout();
        $this->get("/studio/photos/$id")->assertRedirect('/login');
    }

    public function test_admin_area_is_blocked_for_regular_users(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();
    }
}
