<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SanghaNight::query()->updateOrCreate(
            ['group_name' => 'Group 1'],
            [
                'group_name' => 'Group 1',
                'sat_on' => '2026-12-02',
                'center_name' => 'Center 1',
                'teacher_name' => 'Teacher 1',
                'cushions' => 3,
                'beginners' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SanghaNight::query()->updateOrCreate(
            ['group_name' => 'Group 2'],
            [
                'group_name' => 'Group 2',
                'sat_on' => '2026-12-03',
                'center_name' => 'Center 2',
                'teacher_name' => 'Teacher 2',
                'cushions' => 7,
                'beginners' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SanghaNight::query()->updateOrCreate(
            ['group_name' => 'Group 3'],
            [
                'group_name' => 'Group 3',
                'sat_on' => '2026-12-04',
                'center_name' => 'Center 3',
                'teacher_name' => 'Teacher 3',
                'cushions' => 11,
                'beginners' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Sanghahall Center',
                'reach' => 'desk1@buddhist-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Sanghahall Center',
                'reach' => 'desk2@buddhist-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Sanghahall Center',
                'reach' => 'desk3@buddhist-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
