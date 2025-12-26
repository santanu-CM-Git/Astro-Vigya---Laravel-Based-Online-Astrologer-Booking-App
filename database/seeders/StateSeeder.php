<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $state = [
            [
                'state'=>'Andhra Pradesh',
                'status'=>'1'
            ],
            [
                'state'=>'Arunachal Pradesh',
                'status'=>'1'
            ],
            [
                'state'=>'Assam',
                'status'=>'1'
            ],
            [
                'state'=>'Bihar',
                'status'=>'1'
            ],
            [
                'state'=>'Chhattisgarh',
                'status'=>'1'
            ],
            [
                'state'=>'Goa',
                'status'=>'1'
            ],
            [
                'state'=>'Gujarat',
                'status'=>'1'
            ],
            [
                'state'=>'Haryana',
                'status'=>'1'
            ],
            [
                'state'=>'Himachal Pradesh',
                'status'=>'1'
            ],
            [
                'state'=>'Jharkhand',
                'status'=>'1'
            ],
            [
                'state'=>'Karnataka',
                'status'=>'1'
            ],
            [
                'state'=>'Kerala',
                'status'=>'1'
            ],
            [
                'state'=>'Madhya Pradesh',
                'status'=>'1'
            ],
            [
                'state'=>'Maharashtra',
                'status'=>'1'
            ],
            [
                'state'=>'Manipur',
                'status'=>'1'
            ],
            [
                'state'=>'Meghalaya',
                'status'=>'1'
            ],
            [
                'state'=>'Mizoram',
                'status'=>'1'
            ],
            [
                'state'=>'Nagaland',
                'status'=>'1'
            ],
            [
                'state'=>'Odisha',
                'status'=>'1'
            ],
            [
                'state'=>'Punjab',
                'status'=>'1'
            ],
            [
                'state'=>'Rajasthan',
                'status'=>'1'
            ],
            [
                'state'=>'Sikkim',
                'status'=>'1'
            ],
            [
                'state'=>'Tamil Nadu',
                'status'=>'1'
            ],
            [
                'state'=>'Telangana',
                'status'=>'1'
            ],
            [
                'state'=>'Tripura',
                'status'=>'1'
            ],
            [
                'state'=>'Uttarakhand',
                'status'=>'1'
            ],
            [
                'state'=>'Uttar Pradesh',
                'status'=>'1'
            ],
            [
                'state'=>'West Bengal',
                'status'=>'1'
            ],
            [
                'state'=>'Andaman & Nicobar',
                'status'=>'1'
            ],
            [
                'state'=>'Chandigarh',
                'status'=>'1'
            ],
            [
                'state'=>'Dadra and Nagar Haveli and Daman & Diu',
                'status'=>'1'
            ],
            [
                'state'=>'The Government of NCT of Delhi',
                'status'=>'1'
            ],
            [
                'state'=>'Jammu & Kashmir',
                'status'=>'1'
            ],
            [
                'state'=>'Ladakh',
                'status'=>'1'
            ],
            [
                'state'=>'Lakshadweep',
                'status'=>'1'
            ],
            [
                'state'=>'Puducherry',
                'status'=>'1'
            ],
        ];

        State::insert($state);
    }
}
