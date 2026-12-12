<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetComponent;
use App\Models\LogData;
use App\Models\TodoTask;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreventiveMaintenanceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_opening_root_redirects_to_login_instead_of_showing_dashboard(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/kpi/mttr')->assertRedirect('/login');
        $this->get('/about')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Register di sini');
    }

    public function test_non_operator_registration_fails_with_popup_and_does_not_create_user(): void
    {
        $response = $this->post('/register', [
            'nip' => '19998877',
            'first_name' => 'Tamu',
            'last_name' => 'Umum',
            'email' => 'tamu@pertamina.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHas('register_failed_popup', 'akun gagal dibuat');
        $this->assertDatabaseMissing('users', ['nip' => '19998877']);
    }

    public function test_operator_registration_requires_manager_approval_before_login(): void
    {
        $this->post('/register', [
            'nip' => '19991231',
            'first_name' => 'Dian',
            'last_name' => 'Saputra',
            'email' => 'dian@pertamina.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_operator' => '1',
        ])->assertRedirect('/login');

        $newUser = User::where('nip', '19991231')->firstOrFail();
        $this->assertSame('operator', $newUser->role);
        $this->assertSame('pending', $newUser->status);

        $this->post('/login', [
            'nip' => '19991231',
            'password' => 'password123',
        ])->assertSessionHas('error');
        $this->assertGuest();

        $manager = User::where('role', 'manager')->firstOrFail();
        $this->actingAs($manager)
            ->post(route('users.approve', $newUser))
            ->assertRedirect(route('users.index'));

        $this->assertSame('active', $newUser->fresh()->status);

        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', [
            'nip' => '19991231',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($newUser->fresh());
    }

    public function test_operator_can_crud_operations_damage_maintenance_download_csv_and_view_ews(): void
    {
        $operator = User::where('nip', '19920315')->firstOrFail();
        $asset = Asset::where('code', 'JT1')->firstOrFail();
        $component = AssetComponent::where('asset_id', $asset->id)->where('code', 'A01')->firstOrFail();

        $this->actingAs($operator);

        // Operator can download CSV reports & view Damage Frequency / Total Downtime pages (with per-month filter)
        $this->get('/kpi/mttr')->assertSee('Download CSV');
        $this->get('/kpi/damage-frequency?month=' . now()->format('Y-m'))->assertStatus(200)->assertSee('Damage Frequency')->assertSee('Bulan:');
        $this->get('/kpi/total-downtime?month=' . now()->format('Y-m'))->assertStatus(200)->assertSee('Total Downtime')->assertSee('Bulan:');
        $this->get('/export/csv/mttr')->assertStatus(200);
        $this->get('/export/csv/damage-frequency?month=' . now()->format('Y-m'))->assertStatus(200);
        $this->get('/export/csv/total-downtime?month=' . now()->format('Y-m'))->assertStatus(200);
        $this->get('/export/csv/ews')->assertStatus(200);

        // EWS shows Jetty 1, Jetty 2, Jetty 3 gauges with valid SVG needle rotation and View Components links
        $this->get('/ews')
            ->assertStatus(200)
            ->assertSee('Jetty 1')
            ->assertSee('Jetty 2')
            ->assertSee('Jetty 3')
            ->assertSee('rotate(', false)
            ->assertDontSee('deg)', false)
            ->assertSee('View Components');
        $this->get(route('ews.show', $asset))
            ->assertStatus(200)
            ->assertSee('Frekuensi Kerusakan (30 hari)')
            ->assertSee('PM Compliance');

        // Filtered Log Data Excel (.xlsx) export matches exact workbook templates
        $this->get('/log-data?type=DAMAGE')->assertSee('Download Excel (DAMAGE)');
        $dmgRes = $this->get('/log-data/export/csv?type=DAMAGE')->assertStatus(200);
        $this->assertStringContainsString('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $dmgRes->headers->get('Content-Type'));
        $this->get('/log-data/export/csv?type=OPERATION')->assertStatus(200);
        $this->get('/log-data/export/csv?type=MAINTENANCE')->assertStatus(200);
        $this->get('/log-data/export/csv')->assertStatus(200);

        // To Do List and Maintenance Priority removed from dropdown menu
        $this->get('/')->assertDontSee('To Do List');
        $this->get('/to-do-list')->assertStatus(404);

        // 1. Add OPERATION log (no component_id required)
        $this->post(route('logs.store'), [
            'type' => 'OPERATION',
            'asset_id' => $asset->id,
            'log_date' => now()->toDateString(),
            'operation_start_at' => now()->subHours(5)->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('logs.index'));

        $opLog = LogData::where('type', 'OPERATION')->latest('id')->firstOrFail();
        $this->assertNull($opLog->operation_end_at);

        // Update OPERATION Waktu End
        $this->patch(route('logs.complete', $opLog), [
            'completion_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('logs.index'));
        $this->assertSame('CLOSED', $opLog->fresh()->status);
        $this->assertNotNull($opLog->fresh()->operation_end_at);

        // 2. Add DAMAGE log (even if CLOSED is sent, store forces OPEN)
        $this->post(route('logs.store'), [
            'type' => 'DAMAGE',
            'asset_id' => $asset->id,
            'component_id' => $component->id,
            'failure_start_at' => now()->subHours(2)->format('Y-m-d H:i:s'),
            'failure_mode' => 'Seal Leak',
            'status' => 'CLOSED',
        ])->assertRedirect(route('logs.index'));

        $dmgLog = LogData::where('type', 'DAMAGE')->where('failure_mode', 'Seal Leak')->firstOrFail();
        $this->assertSame('OPEN', $dmgLog->status);
        $this->assertNull($dmgLog->repair_end_at);

        // 3. Add MAINTENANCE log and complete it -> auto closes OPEN DAMAGE log on same component & computes duration!
        $this->post(route('logs.store'), [
            'type' => 'MAINTENANCE',
            'asset_id' => $asset->id,
            'component_id' => $component->id,
            'scheduled_at' => now()->format('Y-m-d H:i:s'),
            'actual_start_at' => now()->subHour()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('logs.index'));

        $mntLog = LogData::where('type', 'MAINTENANCE')->where('status', 'OPEN')->latest('id')->firstOrFail();
        $this->patch(route('logs.complete', $mntLog), [
            'completion_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('logs.index'));

        $this->assertSame('CLOSED', $mntLog->fresh()->status);
        $this->assertSame('CLOSED', $dmgLog->fresh()->status);
        $this->assertNotNull($dmgLog->fresh()->repair_end_at);
        $this->assertNotSame('-', $mntLog->fresh()->duration_label);

        // Operator cannot delete log data
        $this->delete(route('logs.destroy', $mntLog))->assertStatus(403);
        $this->delete(route('logs.destroy.all'))->assertStatus(403);
    }

    public function test_manager_can_view_log_data_only_download_csv_and_manage_users(): void
    {
        $manager = User::where('role', 'manager')->firstOrFail();
        $pendingOperator = User::where('status', 'pending')->firstOrFail();
        $sampleLog = LogData::firstOrFail();

        $this->actingAs($manager);

        // Manager can View & Delete Log Data (single and delete all), but cannot Add/Edit/Update
        $this->get('/log-data')->assertStatus(200)->assertSee('View')->assertSee('Delete All')->assertDontSee('+ Add');
        $this->get(route('logs.show', $sampleLog))->assertStatus(200);
        $this->get('/log-data/create')->assertStatus(403);
        $this->get(route('logs.edit', $sampleLog))->assertStatus(403);

        $this->delete(route('logs.destroy', $sampleLog))->assertRedirect(route('logs.index'));
        $this->assertDatabaseMissing('log_data', ['id' => $sampleLog->id]);

        $this->delete(route('logs.destroy.all'))->assertRedirect(route('logs.index'));
        $this->assertSame(0, LogData::count());

        // Manager has no To Do List
        $this->get('/')->assertStatus(200)->assertDontSee('To Do List');
        $this->get('/to-do-list')->assertStatus(404);

        // Manager can export CSV
        $this->get('/export/csv/priority')->assertStatus(200);

        // Manager can delete operator
        $this->delete(route('users.destroy', $pendingOperator))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $pendingOperator->id]);
    }
}
