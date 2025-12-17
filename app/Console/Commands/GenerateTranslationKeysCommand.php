<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

final class GenerateTranslationKeysCommand extends Command
{
    protected $signature = 'generate:translation-keys';

    protected $description = 'Command description';

    public function handle(): int
    {
        /** @var int $count */
        $count = $this->ask('Please enter count of translation keys you need to generate', '100000');

        $validator = Validator::make(
            ['count' => $count],
            ['count' => ['required', 'int', 'min:1', 'max:10000000']]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first('count'));
        }

        $bar = $this->output->createProgressBar((int)$count);

        $bar->start();

        for ($i = 1; $i <= $count; $i++) {
            TranslationKey::factory()
                ->hasAttached(
                    factory: Locale::all(),
                    pivot: [
                        'value' => fake()->word(),
                    ]
                )
                ->hasAttached(Tag::all())
                ->create();

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);

        $this->info("{$count} translation key has been generated.");

        return self::SUCCESS;
    }
}
