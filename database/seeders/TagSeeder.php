<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

final class TagSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            [
                'name' => 'mobile',
            ],
            [
                'name' => 'desktop',
            ],
            [
                'name' => 'web',
            ],
        ])->each(function (array $locale) {
            Tag::query()
                ->updateOrCreate($locale);
        });
    }
}
