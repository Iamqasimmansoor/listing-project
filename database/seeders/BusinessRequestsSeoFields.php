<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessRequestsSeoFields extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('seo_fields')->insert(array (
            0 =>
                array (
                    'page_title' => 'add-business'
                ),
                array (
                    'page_title' => 'edit-business'
                ),
                array (
                    'page_title' => 'delete-business'
                )
            )
        );
    }
}
