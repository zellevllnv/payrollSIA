<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_and_view_payroll(): void
    {
        $user = User::factory()->create();
        $employee = Employee::create([
            'employee_id' => 'EMP-001',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@example.com',
            'position' => 'Warehouse Staff',
            'base_salary' => 25000,
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post('/payroll', [
            'employee_id' => $employee->id,
            'period_start' => '2026-11-01',
            'period_end' => '2026-11-30',
            'base_salary' => 25000,
            'status' => 'draft',
        ]);

        $response->assertRedirect('/payroll');
        $payroll = Payroll::firstOrFail();
        $this->assertEquals(25000, $payroll->gross_pay);
        $this->assertEquals(25000, $payroll->net_pay);

        $this->actingAs($user)
            ->get("/payroll/{$payroll->id}")
            ->assertOk();
    }

    public function test_payroll_period_must_end_on_or_after_start(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/payroll', [
            'employee_id' => 1,
            'period_start' => '2026-11-30',
            'period_end' => '2026-11-01',
            'base_salary' => 25000,
            'status' => 'draft',
        ])
            ->assertSessionHasErrors(['employee_id', 'period_end']);
    }

    public function test_guest_cannot_access_payroll_workflow(): void
    {
        $this->get('/payroll')->assertRedirect('/login');
    }

    public function test_guest_can_register_account(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new-user@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'new-user@example.com',
        ]);
    }
}
