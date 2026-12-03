<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Fado, sean-nós, and a choir'],
            [
                'title' => 'Fado, sean-nós, and a choir',
                'happened_on' => 'Three rooms',
                'place' => 'Lisbon, Ireland, and a parish',
                'summary' => 'Fado is a Portuguese song with a guitarra. Sean-nós is unaccompanied Irish singing. A Lutheran hymn is neither.',
                'practice' => 'One card, one tradition.',
                'source' => 'Song traditions',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The three billy goats'],
            [
                'title' => 'The three billy goats',
                'happened_on' => 'For children',
                'place' => 'Norwegian telling',
                'summary' => 'Three goats and a troll under a bridge. A public children\'s tale.',
                'practice' => 'Keep it short. The smallest goat goes first.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A toast'],
            [
                'title' => 'A toast',
                'happened_on' => 'Skål, santé, cin cin',
                'place' => 'Do not mix the table',
                'summary' => 'The word and the eye contact change with the country.',
                'practice' => 'Wait for the host.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A parish church and a town hall'],
            [
                'title' => 'A parish church and a town hall',
                'happened_on' => 'The square',
                'place' => 'A named town',
                'summary' => 'Christmas markets in Nuremberg, Strasbourg, and Vienna are different towns with different biscuits.',
                'practice' => 'Name the square.',
                'source' => 'City custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Civil, then church, then a barn'],
            [
                'title' => 'Civil, then church, then a barn',
                'happened_on' => 'Often three rooms',
                'place' => 'Much of Europe',
                'summary' => 'The legal signing may be in the morning and the party at night.',
                'practice' => 'The law is the country\'s. This app does not marry anyone.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lace and wood'],
            [
                'title' => 'Lace and wood',
                'happened_on' => 'A town\'s hand',
                'place' => 'Bruges, Burano, Konjic',
                'summary' => 'Bobbin lace and wood carving are town skills. The pattern is local.',
                'practice' => 'Buy from the workshop, not a sticker that says Europe.',
                'source' => 'Craft towns',
            ]
        );
    }
}
