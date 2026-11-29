<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\RoshbarMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SalesmanPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_salesman_makes_invoices_and_adds_expenses_only(): void
    {
        $this->seed(RoshbarMenuSeeder::class);
        $s = User::factory()->create(['role' => 'cashier']);
        $this->actingAs($s);

        // Can make an invoice (pay later, so it would otherwise be cancellable).
        $v = ProductVariant::query()->firstOrFail();
        $this->postJson('/orders', ['uuid' => (string) Str::uuid(), 'order_type' => 'takeaway',
            'items' => [['variant_id' => $v->id, 'quantity' => 1]], 'payments' => []])->assertCreated();
        $order = Order::query()->sole();

        // Can't cancel it.
        $this->post('/orders/'.$order->id.'/cancel', ['reason' => 'test cancel'])->assertForbidden();
        $this->assertNotSame('cancelled', $order->fresh()->status);
        $this->get('/orders/'.$order->id)->assertOk()->assertDontSee('Cancel order');

        // Can add an expense, but not edit or delete it.
        $cat = ExpenseCategory::query()->first() ?? ExpenseCategory::query()->create(['name' => 'Market']);
        $this->post('/expenses', ['expense_category_id' => $cat->id, 'amount' => '100', 'note' => 'ice'])->assertRedirect();
        $e = Expense::query()->sole();
        $this->put('/expenses/'.$e->id, ['expense_category_id' => $cat->id, 'amount' => '1'])->assertForbidden();
        $this->delete('/expenses/'.$e->id)->assertForbidden();
        $this->assertSame('100.00', (string) $e->fresh()->amount);

        // No admin pages.
        $this->get('/admin/products')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/reports/sales')->assertForbidden();
    }
}
