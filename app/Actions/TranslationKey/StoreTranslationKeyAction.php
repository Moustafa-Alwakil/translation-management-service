<?php

declare(strict_types=1);

namespace App\Actions\TranslationKey;

use App\Models\TranslationKey;

final class StoreTranslationKeyAction
{
    public TranslationKey $translationKey;

    /**
     * @param array{
     *     'key': string,
     *     'translations': array<array{
     *         'locale_id': int,
     *         'value': string,
     *     }>,
     *     'tags': array<int>
     * } $data
     */
    public function __invoke(array $data): void
    {
        $this->translationKey = new TranslationKey;

        $this->translationKey->key = $data['key'];

        $this->translationKey->save();

        $this->translationKey->tags()->sync($data['tags']);

        $this->translationKey->locales()->sync($this->formatTranslationForSync($data['translations']));
    }

    /**
     * @param array<array{
     *          'locale_id': int,
     *          'value': string,
     *      }> $translations
     * @return array<int, array<string, string>>
     */
    private function formatTranslationForSync(array $translations): array
    {
        $formattedTranslations = [];

        foreach ($translations as $translation) {
            $formattedTranslations[$translation['locale_id']] = ['value' => $translation['value']];
        }

        return $formattedTranslations;
    }
}
