<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\Locale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Locale */
final class LocaleResource extends JsonResource
{
    /**
     * @return array<mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'value' => $this->whenPivotLoaded('translation_key_locale', function () {
                return $this->pivot->value;
            }),

            'translationKeys' => TranslationKeyResource::collection($this->whenLoaded('translationKeys')),
        ];
    }
}
