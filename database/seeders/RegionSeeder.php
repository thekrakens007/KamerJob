<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('regions')->insertOrIgnore([
			[
				'nom'       => 'Extreme Nord',
			],
			[
				'nom'       => 'Nord',
			],
			[
				'nom'       => 'Adamaoua',
			],
            [
				'nom'       => 'Ouest',
			],
			[
				'nom'       => 'Nord Ouest',
			],
            [
				'nom'       => 'Sud Ouest',
			],

            [
				'nom'       => 'Littoral',

			],
            [
				'nom'       => 'Centre',

			],

            [
				'nom'       => 'Est',

			],
            [
				'nom'       => 'Sud',
			],

		]);
    }
}
