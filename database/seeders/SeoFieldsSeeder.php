<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeoFieldsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('seo_fields')->insert(array (
            0 =>
                array (
                    'page_title' => 'terms-conditions'
                ),
                array (
                    'page_title' => 'privacy-policy'
                )
            )
        );
    }
}
