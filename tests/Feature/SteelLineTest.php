<?php

namespace Tests\Feature;

use App\Models\Repair;
use App\Models\Status;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SteelLineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_employee_can_open_repair_form(): void
    {
        $this->actingAs(User::factory()->create())->get(route('repairs.create'))->assertOk();
    }

    public function test_admin_cannot_open_employee_repair_form(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('repairs.create'))->assertForbidden();
    }

    public function test_employee_cannot_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.repairs'))->assertForbidden();
    }

    public function test_employee_can_create_repair_with_new_status(): void
    {
        $employee = User::factory()->create();
        $this->actingAs($employee);
        Livewire::test('pages::repairs.create')
            ->set('workshop', Repair::WORKSHOPS[0])
            ->set('equipment', Repair::EQUIPMENT[0])
            ->set('inventory', '004512')
            ->set('priority', 'плановый')
            ->set('date', now()->addDay()->toDateString())
            ->set('description', 'Неисправность привода оборудования')
            ->call('save')
            ->assertRedirect(route('repairs.index'));
        $this->assertDatabaseHas('repairs', ['user_id' => $employee->id, 'inventory' => '004512', 'status_id' => Status::where('title', Status::NEW)->value('id')]);
    }

    public function test_inventory_and_description_are_validated(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test('pages::repairs.create')
            ->set('workshop', Repair::WORKSHOPS[0])->set('equipment', Repair::EQUIPMENT[0])
            ->set('inventory', '4512')->set('date', now()->addDay()->toDateString())->set('description', 'сломалось')
            ->call('save')->assertHasErrors(['inventory', 'description']);
    }

    public function test_admin_cannot_reject_repair_without_comment(): void
    {
        $repair = User::factory()->create()->repairs()->create(['status_id' => Status::where('title', Status::NEW)->value('id'), 'workshop' => Repair::WORKSHOPS[0], 'equipment' => Repair::EQUIPMENT[0], 'inventory' => '004512', 'priority' => 'аварийный', 'date' => now()->addDay(), 'description' => 'Срочная неисправность оборудования']);
        $this->actingAs(User::factory()->admin()->create());
        Livewire::test('pages::admin.repairs')->set("statusIds.{$repair->id}", Status::where('title', Status::REJECTED)->value('id'))->call('save', $repair->id)->assertHasErrors("comments.{$repair->id}");
    }
}
