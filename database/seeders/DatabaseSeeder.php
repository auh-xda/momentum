<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $current = config('app.version');

        $latest = json_decode(file_get_contents(storage_path('config.json')), true)['version'];

        if (version_compare($latest, $current)) {
            $versions = scandir(base_path('database/seeders/'));

            foreach ($versions as $version) {
                if ($version === '.' || $version === '..') {
                    continue;
                }

                if (!is_dir(base_path('database/seeders/'.$version))) {
                    continue;
                }

                $seederVersion = str_replace('_', '.', $version);
                $seederVersion = str_replace('v.', '', $seederVersion);

                if (!version_compare($latest, $seederVersion)) {
                    continue;
                }

                $seederClass = 'Database\\Seeders\\'.$version.'\\DatabaseSeeder';

                Artisan::call('db:seed', ['--class' => $seederClass]);
            }
        }
    }
}
