<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RetreatPlan::query()->updateOrCreate(
            ['retreat_name' => 'Retreat 1'],
            [
                'retreat_name' => 'Retreat 1',
                'starts_on' => '2026-12-02',
                'ends_on' => '2026-12-02',
                'center_name' => 'Center 1',
                'teacher_name' => 'Teacher 1',
                'silent' => true,
                'seats_open' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\RetreatPlan::query()->updateOrCreate(
            ['retreat_name' => 'Retreat 2'],
            [
                'retreat_name' => 'Retreat 2',
                'starts_on' => '2026-12-03',
                'ends_on' => '2026-12-03',
                'center_name' => 'Center 2',
                'teacher_name' => 'Teacher 2',
                'silent' => false,
                'seats_open' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\RetreatPlan::query()->updateOrCreate(
            ['retreat_name' => 'Retreat 3'],
            [
                'retreat_name' => 'Retreat 3',
                'starts_on' => '2026-12-04',
                'ends_on' => '2026-12-04',
                'center_name' => 'Center 3',
                'teacher_name' => 'Teacher 3',
                'silent' => true,
                'seats_open' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Retreatpath Center',
                'reach' => 'desk1@retreat-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Retreatpath Center',
                'reach' => 'desk2@retreat-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Retreatpath Center',
                'reach' => 'desk3@retreat-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
