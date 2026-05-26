<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocaliteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('localites')->insertOrIgnore([
			[
				'nom'       => 'Bafoussam',
                'region_id' => 3,

			],
			[
				'nom'       => 'Maroua',
                'region_id' => 1,
			],
			[
				'nom'       => 'Dschang',
                'region_id' => 3,
			],
            [
				'nom'       => 'Yaounde',
                'region_id' => 7,
			],
			[
				'nom'       => 'Douala',
                'region_id' => 6,
			],
            [
				'nom'       => 'Nkongsamba',
                'region_id' => 6,
			],

            [
				'nom'       => 'Bertoua',
                'region_id' => 9,

			],
            [
				'nom'       => 'Edea',
                'region_id' => 6,

			],

            [
				'nom'       => 'Bamenda',
                'region_id' => 4,

			],
            [
				'nom'       => 'Buea',
                'region_id' => 5,
			],

		]);
    }
}
