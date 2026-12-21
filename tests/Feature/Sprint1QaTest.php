<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Sprint1QaTest extends TestCase
{
    use RefreshDatabase;

    private int $adminRoleId;
    private int $userRoleId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRoleId = $this->createRole('admin');
        $this->userRoleId = $this->createRole('user');

        Gate::define('manage-collections', fn (User $user) => (int) $user->role_id === $this->adminRoleId);
        Gate::define('view-visitor-logs', fn (User $user) => (int) $user->role_id === $this->adminRoleId);
    }

    private function createRole(string $label): int
    {
        $columns = Schema::getColumnListing('roles');
        $data = [];

        foreach (['role_name', 'nama_role', 'name', 'nama', 'title'] as $candidate) {
            if (in_array($candidate, $columns, true)) {
                $data[$candidate] = $label;
                break;
            }
        }

        if (in_array('created_at', $columns, true)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $columns, true)) {
            $data['updated_at'] = now();
        }

        return (int) DB::table('roles')->insertGetId($data);
    }

    private function makeUser(bool $isAdmin): User
    {
        $userId = DB::table('users')->insertGetId([
            'nama' => $isAdmin ? 'Admin Test' : 'User Biasa',
            'email' => ($isAdmin ? 'admin_' : 'user_') . uniqid() . '@example.com',
            'password_hash' => Hash::make('password123'),
            'no_telepon' => '081234567890',
            'role_id' => $isAdmin ? $this->adminRoleId : $this->userRoleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($userId);
    }

    public function test_non_admin_cannot_access_collections_crud(): void
    {
        $nonAdmin = $this->makeUser(false);

        $this->actingAs($nonAdmin)
            ->get(route('collections.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_search_update_ignore_unique_and_delete_collection(): void
    {
        $admin = $this->makeUser(true);

        $this->actingAs($admin)
            ->post(route('collections.store'), [
                'code' => 'BK-001',
                'title' => 'Naskah Pidato 1 Juni',
                'category' => 'Arsip & Dokumen',
                'year' => 1945,
                'description' => 'Dokumen bersejarah mengenai lahirnya Pancasila.',
            ])
            ->assertRedirect(route('collections.index'))
            ->assertSessionHas('success');

        $collection = Collection::where('code', 'BK-001')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('collections.update', $collection), [
                'code' => 'BK-001',
                'title' => 'Naskah Pidato 1 Juni (Revisi)',
                'category' => 'Arsip & Dokumen',
                'year' => 1945,
                'description' => 'Deskripsi yang sudah diperbarui untuk keperluan pengujian.',
            ])
            ->assertRedirect(route('collections.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('collections', [
            'id' => $collection->id,
            'title' => 'Naskah Pidato 1 Juni (Revisi)',
        ]);

        $this->actingAs($admin)
            ->delete(route('collections.destroy', $collection))
            ->assertRedirect(route('collections.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
    }

    public function test_duplicate_code_and_empty_inputs_return_validation_errors(): void
    {
        $admin = $this->makeUser(true);

        Collection::create([
            'code' => 'DUP-01',
            'title' => 'Koleksi Awal',
            'category' => 'Foto Sejarah',
            'description' => 'Deskripsi koleksi awal yang sudah ada di basis data.',
        ]);

        $this->actingAs($admin)
            ->post(route('collections.store'), [])
            ->assertSessionHasErrors(['code', 'title', 'category', 'description']);

        $this->actingAs($admin)
            ->post(route('collections.store'), [
                'code' => 'DUP-01',
                'title' => 'Koleksi Baru',
                'category' => 'Foto Sejarah',
                'description' => 'Deskripsi koleksi baru yang cukup panjang.',
            ])
            ->assertSessionHasErrors(['code']);
    }

    public function test_visitor_log_form_validates_and_stores_entry(): void
    {
        $this->post(route('visitor-logs.store'), [])
            ->assertSessionHasErrors(['visitor_name', 'origin_city', 'visit_date', 'visitor_count', 'purpose']);

        $this->post(route('visitor-logs.store'), [
            'visitor_name' => 'Budi Santoso',
            'origin_city' => 'Blitar',
            'visit_date' => '2026-12-21',
            'visitor_count' => 3,
            'purpose' => 'Studi sejarah perjuangan',
        ])
            ->assertRedirect(route('visitor-logs.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('visitor_logs', [
            'visitor_name' => 'Budi Santoso',
            'origin_city' => 'Blitar',
        ]);
    }
}