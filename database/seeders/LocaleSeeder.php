<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Locale;
use Illuminate\Database\Seeder;

final class LocaleSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            [
                'code' => 'en',
            ],
            [
                'code' => 'fr',
            ],
            [
                'code' => 'es',
            ],
        ])->each(function (array $locale) {
            Locale::query()
                ->updateOrCreate($locale);
        });
    }
}
