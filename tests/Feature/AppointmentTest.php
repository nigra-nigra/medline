<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Status;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_patient_can_open_appointment_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('appointment.create'))
            ->assertOk();
    }

    public function test_admin_cannot_open_patient_routes(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('appointment.create'))
            ->assertRedirect(route('admin.records'));
    }

    public function test_patient_cannot_open_admin_records(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.records'))
            ->assertForbidden();
    }

    public function test_admin_can_open_records(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.records'))
            ->assertOk();
    }

    public function test_patient_can_create_appointment_with_new_status(): void
    {
        $patient = User::factory()->create();

        $this->actingAs($patient);

        Livewire::test('pages::appointment.create')
            ->set('specialization', 'терапевт')
            ->set('doctor', 'Петрова Мария Ивановна')
            ->set('appointment_date', now()->addDay()->toDateString())
            ->set('appointment_time', '10:30')
            ->set('reason', 'Плановый осмотр')
            ->set('payment', 'банковская карта')
            ->call('createOrder')
            ->assertHasNoErrors();

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertEquals($patient->id, $order->user_id);
        $this->assertEquals(Status::NEW, $order->status->name);
        $this->assertEquals('10:30', $order->appointment_time);
    }

    public function test_patient_sees_only_own_orders(): void
    {
        $patient = User::factory()->create();
        $other = User::factory()->create();

        $statusId = Status::where('name', Status::NEW)->value('id');

        Order::create([
            'user_id' => $patient->id,
            'status_id' => $statusId,
            'specialization' => 'терапевт',
            'doctor' => 'Петрова Мария Ивановна',
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '10:30',
            'reason' => 'Осмотр',
            'payment' => 'наличные',
        ]);

        Order::create([
            'user_id' => $other->id,
            'status_id' => $statusId,
            'specialization' => 'стоматолог',
            'doctor' => 'Смирнов Алексей Викторович',
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '11:00',
            'reason' => 'Чистка',
            'payment' => 'наличные',
        ]);

        $this->actingAs($patient);

        Livewire::test('pages::appointment.index')
            ->assertSee('Осмотр')
            ->assertDontSee('Чистка');
    }

    public function test_admin_can_change_order_status(): void
    {
        $admin = User::factory()->admin()->create();
        $patient = User::factory()->create();

        $order = Order::create([
            'user_id' => $patient->id,
            'status_id' => Status::where('name', Status::NEW)->value('id'),
            'specialization' => 'терапевт',
            'doctor' => 'Петрова Мария Ивановна',
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '10:30',
            'reason' => 'Осмотр',
            'payment' => 'наличные',
        ]);

        $this->actingAs($admin);

        Livewire::test('pages::admin.records')
            ->call('edit', $order->id)
            ->set('status', Status::CONFIRMED)
            ->call('changeStatus', $order->id)
            ->assertHasNoErrors();

        $this->assertEquals(Status::CONFIRMED, $order->fresh()->status->name);
    }
}