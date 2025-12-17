<?php

declare(strict_types=1);

namespace App\Actions\TranslationKey;

use App\Models\TranslationKey;

final class UpdateTranslationKeyAction
{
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
    public function __invoke(TranslationKey $translationKey, array $data): void
    {
        $translationKey->key = $data['key'];

        $translationKey->save();

        $translationKey->tags()->sync($data['tags']);

        $translationKey->locales()->sync($this->formatTranslationForSync($data['translations']));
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
