<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkspaceSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_requires_an_active_session(): void
    {
        $this->getJson('/workspace-search?q=INV')->assertUnauthorized();
    }

    public function test_search_finds_invoices_by_number_and_customer(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => \Database\Factories\UserFactory::testPassword(), 'device_key' => 'search-test'])->assertRedirect();
        $this->withCredentials()->withCookie(config('session.cookie'), session()->getId());
        $this->getJson('/workspace-search?q=a')->assertUnprocessable();
        foreach (['customers', 'head_offices', 'regions', 'branches'] as $table) {
            $ids[$table] = (string) Str::uuid();
            DB::table($table)->insert(['uuid' => $ids[$table], 'name' => 'Demo ERP', 'code' => 'TEST']
                + ($table === 'branches' ? ['head_office_id' => $ids['head_offices'], 'region_id' => $ids['regions']] : []));
        }
        $uuid = (string) Str::uuid();
        DB::table('sales_invoices')->insert([
            'uuid' => $uuid, 'customer_id' => $ids['customers'], 'cabang_id' => $ids['branches'],
            'created_by' => $user->uuid, 'invoice_no' => 'INV/2026/001', 'tanggal' => '2026-12-01',
            'jatuh_tempo' => '2026-12-31', 'total' => 150000, 'remaining_amount' => 150000,
        ]);
        foreach (['INV%2F2026', 'Demo'] as $term) {
            $this->getJson('/workspace-search?q='.$term)->assertOk()
                ->assertJsonPath('0.title', 'INV/2026/001')
                ->assertJsonPath('0.url', route('sales-invoices.show', $uuid));
        }
        $this->getJson('/workspace-search?q=missing')->assertExactJson([]);
    }
}
