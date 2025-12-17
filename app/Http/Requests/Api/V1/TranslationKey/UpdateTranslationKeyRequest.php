<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\TranslationKey;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

final class UpdateTranslationKeyRequest extends FormRequest
{
    /**
     * @return array<string, string|array<string|Unique|Exists>>
     */
    public function rules(): array
    {
        /** @var TranslationKey $translationKey */
        $translationKey = $this->route('translation_key');

        return [
            'key' => ['required', 'string', 'max:255', Rule::unique(TranslationKey::class)->ignoreModel($translationKey)],
            'translations' => 'required|array|min:'.Locale::count(),
            'translations.*' => 'required|array',
            'translations.*.locale_id' => ['required', 'distinct', 'int', 'min:1', Rule::exists(Locale::class, 'id')],
            'translations.*.value' => 'required|string|max:65535',
            'tags' => 'required|array',
            'tags.*' => ['required', 'int', 'min:1', Rule::exists(Tag::class, 'id')],
        ];
    }
}
