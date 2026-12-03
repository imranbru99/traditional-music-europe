<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Twelve grapes'],
            [
                'title' => 'Twelve grapes',
                'happened_on' => 'Midnight, 31 December',
                'place' => 'Spain',
                'summary' => 'One grape on each bell. A missed grape is a joke, not a sin.',
                'practice' => 'Have the grapes peeled if children are eating.',
                'source' => 'Spanish New Year',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What not to call a costume'],
            [
                'title' => 'What not to call a costume',
                'happened_on' => 'A festival',
                'place' => 'Europe',
                'summary' => 'A kilt is Scottish. A bunad is Norwegian and regional. A dirndl is Bavarian and Austrian festival dress.',
                'practice' => 'Wear the one you were invited to wear.',
                'source' => 'Dress custom',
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
            ['title' => 'You are a guest'],
            [
                'title' => 'You are a guest',
                'happened_on' => 'A village feast',
                'place' => 'Europe',
                'summary' => 'A feast has a table plan. Moving a chair can insult a grandparent.',
                'practice' => 'Sit where you are put.',
                'source' => 'Table custom',
            ]
        );
    }
}
