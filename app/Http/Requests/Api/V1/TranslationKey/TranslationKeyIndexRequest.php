<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\TranslationKey;

use App\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

final class TranslationKeyIndexRequest extends FormRequest
{
    /**
     * @return array<string, string|array<string|Exists>>
     */
    public function rules(): array
    {
        return [
            'key' => 'nullable|string|max:50',
            'tags' => 'nullable|array',
            'tags.*' => ['required', 'distinct', 'int', 'min:1', 'distinct', Rule::exists(Tag::class, 'id')],
            'value' => 'nullable|string|max:100',
        ];
    }
}
