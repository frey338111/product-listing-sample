<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HmhCustomerGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            ['group_id' => 0, 'group_title' => 'Guest Customers'],
            ['group_id' => 1, 'group_title' => 'General Readers'],
            ['group_id' => 2, 'group_title' => 'Book Club Members'],
            ['group_id' => 3, 'group_title' => 'Student Readers'],
            ['group_id' => 4, 'group_title' => 'Trade Customers'],
        ];

        foreach ($groups as $group) {
            DB::table('hmh_customer_group')->updateOrInsert(
                ['group_id' => $group['group_id']],
                $group
            );
        }
    }
}
