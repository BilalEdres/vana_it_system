<?php

namespace App\Models;
use Illuminate\Support\Arr;


class Employee {

public static function all(): array
{
return  [
        [
            'id' => '1',
            'name' => 'Barz Emad',
            'department' => 'CEO',
            'pc' => 'PC 01',

        ],
        [
            'id' => '2',
            'name' => 'Bilal Edres',
            'department' => 'It Department',
            'pc' => 'PC 02',


        ],
        [
            'id' => '3',
            'name' => 'Mohammed ',
            'department' => 'It Department',
            'pc' => 'PC 03',

        ],
        [
            'id' => '4',
            'name' => 'Ali Ayoob ',
            'department' => 'IT Department',
            'pc' => 'PC 04',
        ],

        [
            'id' => '5',
            'name' => 'Aya Edres',
            'department' => 'Project Department',
            'pc' => 'PC 05',
        ],
        [
            'id' => '6',
            'name' => 'shahad',
            'department' => 'Project Department',
            'pc' => 'PC 06',
        ],
        [
            'id' => '7',
            'name' => 'Sahar',
            'department' => 'Project Department',
            'pc' => 'PC 07',
        ],
        [
            'id' => '8',
            'name' => 'Mustafa',
            'department' => 'Project Department',
            'pc' => 'PC 08',
        ],
    ];

}

public static function find(int $id):array
{
 return Arr::first(static::all(),fn($user) =>$user['id']==$id );



}

};

?>