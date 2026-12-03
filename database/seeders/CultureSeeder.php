<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Onsen towns'],
            [
                'title' => 'Onsen towns',
                'happened_on' => 'A soak',
                'place' => 'Kusatsu, Beppu, Dogo, Hakone',
                'summary' => 'Hot-spring towns with public baths. You wash before you enter. The towel stays out of the water.',
                'practice' => 'Tattoos are refused at many baths. Read the door.',
                'source' => 'Bathhouse custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shoes off'],
            [
                'title' => 'Shoes off',
                'happened_on' => 'The genkan',
                'place' => 'Japan',
                'summary' => 'Shoes stop at the step. Slippers for the hall, and a different pair for the toilet in many homes.',
                'practice' => 'Follow the host. Do not wander in outdoor shoes.',
                'source' => 'House custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kusatsu'],
            [
                'title' => 'Kusatsu',
                'happened_on' => 'A public bath town',
                'place' => 'Gunma',
                'summary' => 'Yumomi, the stirring of the water, is performed for visitors. The bath rules are on the wall.',
                'practice' => 'Wash first. No towel in the water.',
                'source' => 'Town bath custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Dogo'],
            [
                'title' => 'Dogo',
                'happened_on' => 'A historic bathhouse',
                'place' => 'Matsuyama',
                'summary' => 'A wooden public bath with a recorded past. There is a fee and a route.',
                'practice' => 'Follow the painted route.',
                'source' => 'Bathhouse custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Beppu'],
            [
                'title' => 'Beppu',
                'happened_on' => 'Many kinds of water',
                'place' => 'Oita',
                'summary' => 'The \'hells\' are for looking at. Not every pool is for bathing.',
                'practice' => 'Read the sign before you step in.',
                'source' => 'Town guidance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Tattoos'],
            [
                'title' => 'Tattoos',
                'happened_on' => 'Often refused',
                'place' => 'Japan',
                'summary' => 'Many baths still refuse tattoos. Some have set aside days or private tubs.',
                'practice' => 'Check before you travel.',
                'source' => 'Bathhouse custom',
            ]
        );
    }
}
