<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Setting;
use App\Support\Content;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Fills in the starting content; does nothing when content already exists. */
    public function run(): void
    {
        if (Setting::exists()) {
            return;
        }

        foreach (config('portfolio.projects') as $i => $project) {
            Project::firstOrCreate(['title' => $project['title']], $project + ['position' => $i + 1]);
        }

        foreach (Content::defaults() as $name => $value) {
            Setting::create(compact('name', 'value'));
        }
    }
}
