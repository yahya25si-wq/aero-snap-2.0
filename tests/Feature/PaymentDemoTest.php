<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([PlanSeeder::class, CatalogSeeder::class]);
    }

    private function order(User $user, string $plan = 'Pro', array $extra = []): Transaction
    {
        $p = Plan::where('name', $plan)->firstOrFail();
        $this->actingAs($user)->post(route('packages.store', $p), ['payment_method' => 'qris'] + $extra)->assertRedirect();

        return Transaction::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    public function test_locale_is_indonesian(): void
    {
        $this->assertSame('id', app()->getLocale());
        $this->post('/login', [])->assertSessionHasErrors(['email' => 'Email wajib diisi.']);
    }

    public function test_amount_comes_from_database_not_from_input(): void
    {
        $user = User::factory()->create();
        $tx = $this->order($user, 'Pro', ['amount' => 1, 'status' => 'paid']);

        $this->assertEquals(Plan::where('name', 'Pro')->value('price'), $tx->amount);
        $this->assertSame('pending', $tx->status);
        $this->assertSame('unpaid', $tx->demo_status);
        $this->assertTrue($tx->is_demo);
        $this->assertStringStartsWith('AS', $tx->invoice_number);
    }

    public function test_free_plan_has_no_checkout(): void
    {
        $free = Plan::where('name', 'Gratis')->firstOrFail();
        $this->actingAs(User::factory()->create())->get(route('packages.checkout', $free))->assertRedirect(route('photobooth'));
        $this->post(route('packages.store', $free), ['payment_method' => 'qris'])->assertNotFound();
    }

    public function test_bank_transfer_requires_a_bank(): void
    {
        $pro = Plan::where('name', 'Pro')->firstOrFail();
        $this->actingAs(User::factory()->create())->post(route('packages.store', $pro), ['payment_method' => 'bank'])->assertSessionHasErrors('bank_code');
    }

    public function test_demo_success_activates_subscription_once(): void
    {
        $user = User::factory()->create();
        $tx = $this->order($user);

        $this->post(route('payments.simulate', $tx), ['result' => 'success'])->assertSessionHas('success');
        $this->assertSame('paid', $tx->fresh()->status);
        $this->assertSame('success', $tx->fresh()->demo_status);
        $this->assertSame(1, $user->fresh()->tierRank());
        $this->assertSame(1, $user->subscriptions()->count());

        $this->post(route('payments.simulate', $tx), ['result' => 'success'])->assertStatus(422);
        $this->assertSame(1, $user->subscriptions()->count());
    }

    public function test_failed_and_expired_do_not_activate(): void
    {
        $user = User::factory()->create();
        $a = $this->order($user);
        $this->post(route('payments.simulate', $a), ['result' => 'failed']);
        $this->assertSame('failed', $a->fresh()->demo_status);

        $b = $this->order($user);
        $b->update(['expires_at' => now()->subMinute()]);
        $this->get(route('payments.show', $b))->assertOk();
        $this->assertSame('expired', $b->fresh()->demo_status);
        $this->assertSame(0, $user->fresh()->tierRank());
    }

    public function test_other_users_cannot_see_or_change_a_transaction(): void
    {
        $tx = $this->order(User::factory()->create());
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('payments.show', $tx))->assertNotFound();
        $this->post(route('payments.simulate', $tx), ['result' => 'success'])->assertNotFound();
        $this->post(route('payments.confirm', $tx))->assertNotFound();
    }

    public function test_history_and_profile_pages_render_in_indonesian(): void
    {
        $user = User::factory()->create();
        $this->order($user);

        $this->actingAs($user)->get(route('payments.index'))->assertOk()->assertSee('Riwayat pembayaran')->assertSee('Simulasi');
        $this->get(route('profile.show'))->assertOk()->assertSee('Status keanggotaan');
        $this->get(route('packages.index'))->assertOk()->assertSee('Pilih paketmu');
    }

    public function test_profile_update_and_password_change(): void
    {
        $user = User::factory()->create(['password' => 'password-lama-1']);
        $this->actingAs($user)->put(route('profile.update'), ['name' => 'Nama Baru', 'email' => $user->email])->assertSessionHas('success');
        $this->assertSame('Nama Baru', $user->fresh()->name);

        $this->put(route('profile.password'), ['current_password' => 'salah', 'password' => 'password-baru-9', 'password_confirmation' => 'password-baru-9'])->assertSessionHasErrors('current_password');
        $this->put(route('profile.password'), ['current_password' => 'password-lama-1', 'password' => 'password-baru-9', 'password_confirmation' => 'password-baru-9'])->assertSessionHas('success');
    }

    public function test_admin_approval_still_works_for_pending_transactions(): void
    {
        $user = User::factory()->create();
        $tx = $this->order($user);
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->patch(route('admin.transactions.approve', $tx))->assertRedirect();
        $this->assertSame(1, $user->fresh()->tierRank());
        $this->patch(route('admin.transactions.approve', $tx))->assertStatus(422);
    }
}
