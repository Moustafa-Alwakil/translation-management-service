<?php

declare(strict_types=1);

namespace App\Actions\TranslationKey;

use App\Models\TranslationKey;

final class DestroyTranslationKeyAction
{
    public function __invoke(TranslationKey $translationKey): void
    {
        $translationKey->delete();
    }
}
