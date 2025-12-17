<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\TranslationKey;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin TranslationKey */
final class TranslationKeyResource extends JsonResource
{
    /**
     * @return array<mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,

            'locales' => LocaleResource::collection($this->whenLoaded('locales')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
