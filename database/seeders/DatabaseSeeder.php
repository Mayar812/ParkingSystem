<?php

namespace Database\Seeders;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'full_name' => 'Parking Administrator',
            'email' => 'admin@limu.edu.ly',
            'password_hash' => Hash::make('password'),
            'role' => 'Administrator',
        ]);

        $students = collect(['Ahmed Ali', 'Sara Omar', 'Mohamed Salem'])->map(
            fn ($name, $i) => User::create([
                'full_name' => $name,
                'email' => 'student' . ($i + 1) . '@limu.edu.ly',
                'password_hash' => Hash::make('password'),
                'role' => 'Student',
            ])
        );

        // 4 lots, 240 spaces (same as the design)
        $lots = [
            ['A', 'Main Campus', 'Near the Main Gate', 80],
            ['B', 'North Campus', 'Near the Engineering Building', 60],
            ['C', 'South Campus', 'Near the Library', 60],
            ['D', 'South Campus', 'Behind the Main Building', 40],
        ];

        foreach ($lots as [$letter, $campus, $description, $count]) {
            $lot = ParkingLot::create([
                'lot_name' => "Lot {$letter}",
                'campus' => $campus,
                'description' => $description,
            ]);

            for ($n = 1; $n <= $count; $n++) {
                ParkingSpace::create([
                    'space_number' => $letter . '-' . str_pad($n, 2, '0', STR_PAD_LEFT),   // e.g. A-01
                    'lot_id' => $lot->lot_id,
                    'managed_by' => $admin->user_id,
                ]);
            }
        }

        // Spaces under maintenance: C-04 and most of Lot D (so Lot D shows Low Availability)
        ParkingSpace::where('space_number', 'C-04')
            ->orWhereBetween('space_number', ['D-05', 'D-34'])
            ->update(['is_unavailable' => true]);

        // Reservations today: student1 has C-18 (Confirmed), student2 has B-05 (Checked In)
        foreach (['C-18' => 'Confirmed', 'B-05' => 'Checked In'] as $number => $status) {
            $student = $students->shift();
            Reservation::create([
                'student_id' => $student->user_id,
                'space_id' => ParkingSpace::where('space_number', $number)->value('space_id'),
                'reservation_date' => now()->toDateString(),
                'reserved_at' => now(),
                'checked_in_at' => $status === 'Checked In' ? now() : null,
                'status' => $status,
            ]);
        }
    }
}