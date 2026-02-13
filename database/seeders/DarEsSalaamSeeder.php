<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\Street;

class DarEsSalaamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dsm = Region::firstOrCreate(['name' => 'Dar es Salaam']);

        // Districts and some sample Wards/Streets
        $districts = [
            'Ilala' => [
                'Kivukoni' => ['Kivukoni Front', 'Sea View', 'Magogoni'],
                'Upanga East' => ['Upanga', 'Charambe'],
                'Kisutu' => ['Kisutu', 'Mtendeni'],
            ],
            'Kinondoni' => [
                'Magomeni' => ['Makuti', 'Suna'],
                'Kinondoni' => ['Kinondoni Shamba', 'Kinondoni Mjini'],
                'Oysterbay' => ['Oysterbay', 'Masaki'],
            ],
            'Temeke' => [
                'Keko' => ['Keko Juu', 'Keko Magurumbasi'],
                'Chang\'ombe' => ['Toroli', 'Bora'],
            ],
            'Ubungo' => [
                'Manzese' => ['Midizini', 'Mnazi Mmoja'],
                'Ubungo' => ['Ubungo Kisiwani', 'Ubungo Maji'],
            ],
            'Kigamboni' => [
                'Kigamboni' => ['Ferry', 'Mji Mwema'],
                'Tungi' => ['Tungi', 'Muungano'],
            ],
        ];

        foreach ($districts as $districtName => $wards) {
            $district = District::firstOrCreate([
                'name' => $districtName,
                'region_id' => $dsm->id,
            ]);

            foreach ($wards as $wardName => $streets) {
                $ward = Ward::firstOrCreate([
                    'name' => $wardName,
                    'district_id' => $district->id,
                ]);

                foreach ($streets as $streetName) {
                    Street::firstOrCreate([
                        'name' => $streetName,
                        'ward_id' => $ward->id,
                    ]);
                }
            }
        }
    }
}
