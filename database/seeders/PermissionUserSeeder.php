<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permission_users')->insertOrIgnore([
			[
				'user_id'       => 1,
				'permission_id'        => 1,
			],
            [
				'user_id'       => 1,
				'permission_id'        => 2,
			],
		]);
    }
}
