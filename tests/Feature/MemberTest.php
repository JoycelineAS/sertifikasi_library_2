<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Member;

class MemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_screen_can_be_rendered()
    {
        $response = $this->get(route('members.index'));
        $response->assertStatus(200);
    }

    public function test_new_member_can_be_added()
    {
        $memberData = [
            'name' => 'John Doe',
            'member_id' => 'MEM001',
            'email' => 'john@example.com',
        ];

        $response = $this->post(route('members.store'), $memberData);

        $response->assertRedirect(route('members.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('members', $memberData);
    }

    public function test_member_can_be_updated()
    {
        $member = Member::create([
            'name' => 'Jane Doe',
            'member_id' => 'MEM002',
            'email' => 'jane@example.com',
        ]);

        $updatedData = [
            'name' => 'Jane Smith',
            'member_id' => 'MEM002',
            'email' => 'jane.smith@example.com',
        ];

        $response = $this->put(route('members.update', $member), $updatedData);

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('members', ['name' => 'Jane Smith']);
    }

    public function test_member_can_be_soft_deleted()
    {
        $member = Member::create([
            'name' => 'To Delete',
            'member_id' => 'MEM003',
            'email' => 'delete@example.com',
        ]);

        $response = $this->delete(route('members.destroy', $member));

        $response->assertRedirect(route('members.index'));
        $this->assertSoftDeleted('members', ['id' => $member->id]);
    }

    public function test_member_can_be_restored()
    {
        $member = Member::create([
            'name' => 'To Restore',
            'member_id' => 'MEM004',
            'email' => 'restore@example.com',
        ]);

        $member->delete();

        $response = $this->patch(route('members.restore', $member->id));

        $response->assertRedirect(route('members.trash'));
        $this->assertNotSoftDeleted('members', ['id' => $member->id]);
    }
}
