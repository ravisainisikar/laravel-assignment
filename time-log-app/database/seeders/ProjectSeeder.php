<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        Project::insert([

            ['name'=>'Ecommerce'],
            ['name'=>'CRM'],
            ['name'=>'HRMS'],
            ['name'=>'Inventory'],
            ['name'=>'ERP']

        ]);
    }
}
