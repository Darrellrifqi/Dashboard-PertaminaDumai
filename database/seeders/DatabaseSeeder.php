<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetComponent;
use App\Models\LogData;
use App\Models\TodoTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::create([
            'nip' => '19850101',
            'name' => 'Budi Santoso',
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'manager@pertamina.test',
            'phone' => '081234567890',
            'role' => 'manager',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $operator1 = User::create([
            'nip' => '19920315',
            'name' => 'Andi Pratama',
            'first_name' => 'Andi',
            'last_name' => 'Pratama',
            'email' => 'operator@pertamina.test',
            'phone' => '081298765432',
            'role' => 'operator',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'nip' => '19960820',
            'name' => 'Siti Rahma',
            'first_name' => 'Siti',
            'last_name' => 'Rahma',
            'email' => 'siti.rahma@pertamina.test',
            'phone' => '081355551234',
            'role' => 'operator',
            'status' => 'pending',
            'password' => Hash::make('password123'),
        ]);

        // Assets: JT1, JT2, JT3
        $jt1 = Asset::create(['code' => 'JT1', 'name' => 'Jetty 1', 'type' => 'Jetty Facility', 'status' => 'Normal', 'running_hours' => 720]);
        $jt2 = Asset::create(['code' => 'JT2', 'name' => 'Jetty 2', 'type' => 'Jetty Facility', 'status' => 'Warning', 'running_hours' => 720]);
        $jt3 = Asset::create(['code' => 'JT3', 'name' => 'Jetty 3', 'type' => 'Jetty Facility', 'status' => 'Normal', 'running_hours' => 720]);

        $componentSpecs = [
            ['A01', 'Transfer Pump A', 90],
            ['A02', 'Transfer Pump B', 90],
            ['B01', 'Hydraulic System', 42],
            ['C01', 'Valve', 90],
            ['C02', 'Pipeline', 90],
            ['C03', 'Pipeline Support', 180],
            ['D01', 'Marine Loading Arm', 90],
            ['D02', 'Marine Cargo Hose', 30],
            ['E01', 'Rubber Fender', 30],
            ['E02', 'Mooring Bollard', 90],
        ];

        $compMap = [];
        foreach ([$jt1, $jt2, $jt3] as $asset) {
            foreach ($componentSpecs as [$code, $name, $interval]) {
                $compMap[$asset->code][$code] = AssetComponent::create([
                    'asset_id' => $asset->id,
                    'code' => $code,
                    'name' => $name,
                    'interval_days' => $interval,
                    'kpi_name' => 'Condition Index',
                    'ews_status' => 'hijau',
                    'ews_value' => 100,
                    'updated_by' => $operator1->id,
                ]);
            }
        }

        // Seed OPERATION logs (last 30 days so MTBF has real operational hours)
        foreach ([$jt1, $jt2, $jt3] as $idx => $asset) {
            for ($d = 25; $d >= 2; $d -= 4) {
                $start = Carbon::now()->subDays($d)->setTime(6, 0);
                $end = $start->copy()->addHours(22 + $idx);
                LogData::create([
                    'asset_id' => $asset->id,
                    'component_id' => null,
                    'user_id' => $operator1->id,
                    'type' => 'OPERATION',
                    'log_date' => $start->toDateString(),
                    'description' => "Operasi transfer {$asset->name}",
                    'status' => 'CLOSED',
                    'operation_start_at' => $start,
                    'operation_end_at' => $end,
                ]);
            }
        }

        // Seed DAMAGE logs (within 30 days & earlier)
        $damageSeeds = [
            [$jt1, 'A01', 18, 120, 'Seal Wear', 'Aging gasket', 'CLOSED', 'Kebocoran seal Transfer Pump A'],
            [$jt2, 'B01', 10, 240, 'Pressure Drop', 'Hose leak', 'CLOSED', 'Penurunan tekanan Hydraulic System'],
            [$jt2, 'D02', 3, 180, 'Hose Fatigue', 'Wear', 'OPEN', 'Retak minor pada Marine Cargo Hose'],
            [$jt3, 'C01', 22, 90, 'Actuator Lag', 'Valve sticking', 'CLOSED', 'Respon Valve lambat'],
        ];

        foreach ($damageSeeds as [$asset, $code, $daysAgo, $mins, $mode, $cause, $status, $desc]) {
            $start = Carbon::now()->subDays($daysAgo)->setTime(8, 0);
            $end = $status === 'CLOSED' ? $start->copy()->addMinutes($mins) : null;
            LogData::create([
                'asset_id' => $asset->id,
                'component_id' => $compMap[$asset->code][$code]->id,
                'user_id' => $operator1->id,
                'type' => 'DAMAGE',
                'log_date' => $start->toDateString(),
                'description' => $desc,
                'status' => $status,
                'failure_start_at' => $start,
                'repair_end_at' => $end,
                'failure_mode' => $mode,
                'failure_cause' => $cause,
                'downtime_minutes' => $status === 'CLOSED' ? $mins : 0,
            ]);
        }

        // Seed MAINTENANCE logs
        $maintSeeds = [
            [$jt1, 'A01', 17, 120, 'CLOSED', 'Perbaikan & penggantian seal Transfer Pump A'],
            [$jt1, 'D01', 12, 90, 'CLOSED', 'PM rutin Marine Loading Arm'],
            [$jt2, 'B01', 9, 240, 'CLOSED', 'Perbaikan Hydraulic System'],
            [$jt2, 'E01', 4, 60, 'OPEN', 'Inspeksi Rubber Fender'],
            [$jt3, 'C01', 21, 90, 'CLOSED', 'Pelumasan & kalibrasi Valve'],
        ];

        foreach ($maintSeeds as [$asset, $code, $daysAgo, $mins, $status, $desc]) {
            $sched = Carbon::now()->subDays($daysAgo)->setTime(9, 0);
            $actualStart = $sched->copy()->addMinutes(15);
            $maintEnd = $status === 'CLOSED' ? $actualStart->copy()->addMinutes($mins) : null;
            LogData::create([
                'asset_id' => $asset->id,
                'component_id' => $compMap[$asset->code][$code]->id,
                'user_id' => $operator1->id,
                'type' => 'MAINTENANCE',
                'log_date' => $sched->toDateString(),
                'description' => $desc,
                'status' => $status,
                'scheduled_at' => $sched,
                'actual_start_at' => $actualStart,
                'maintenance_end_at' => $maintEnd,
            ]);
        }

        // Seed To Do Tasks for Operator
        TodoTask::create([
            'asset_id' => $jt2->id,
            'component_id' => $compMap['JT2']['D02']->id,
            'assigned_to' => $operator1->id,
            'task_name' => 'Penggantian Marine Cargo Hose JT2',
            'task_type' => 'Corrective Maintenance',
            'description' => 'Segera jadwalkan perbaikan akibat kerusakan OPEN.',
            'due_date' => Carbon::now()->addDays(1)->toDateString(),
            'status' => 'In Progress',
            'notes' => 'Persiapan material.',
            'approved_by' => $manager->id,
        ]);
    }
}
