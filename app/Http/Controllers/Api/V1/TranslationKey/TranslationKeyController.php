<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\TranslationKey;

use App\Actions\TranslationKey\DestroyTranslationKeyAction;
use App\Actions\TranslationKey\StoreTranslationKeyAction;
use App\Actions\TranslationKey\UpdateTranslationKeyAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\TranslationKey\StoreTranslationKeyRequest;
use App\Http\Requests\Api\V1\TranslationKey\TranslationKeyIndexRequest;
use App\Http\Requests\Api\V1\TranslationKey\UpdateTranslationKeyRequest;
use App\Models\TranslationKey;
use App\Pipeline\Filters\TranslationKey\KeyFilter;
use App\Pipeline\Filters\TranslationKey\TagFilter;
use App\Pipeline\Filters\TranslationKey\ValueFilter;
use App\Responses\CustomJsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Pipeline;
use Symfony\Component\HttpFoundation\Response;

final class TranslationKeyController extends Controller
{
    public function index(TranslationKeyIndexRequest $request): JsonResponse
    {
        /** @var Builder<TranslationKey> $query */
        $query = Pipeline::send(TranslationKey::query())
            ->through([
                new KeyFilter($request->str('key')),
                new TagFilter($request->collect('tags')),
                new ValueFilter($request->str('value')),
            ])
            ->thenReturn();

        return $query->with([
            'locales',
            'tags',
        ])
            ->customPaginate()
            ->appends($request->query())
            ->toResourceCollection()
            ->toResponse($request);
    }

    public function store(StoreTranslationKeyRequest $request, StoreTranslationKeyAction $storeTranslationKeyAction): JsonResponse
    {
        /** @var array{
         *     'key': string,
         *     'translations': array<array{
         *         'locale_id': int,
         *         'value': string,
         *     }>,
         *     'tags': array<int>
         * } $data */
        $data = $request->validated();

        $storeTranslationKeyAction($data);

        return CustomJsonResponse::success(
            message: 'Saved Successfully.',
            data: [
                'translation_key' => $storeTranslationKeyAction->translationKey->toResource(),
            ],
            statusCode: Response::HTTP_CREATED,
        );
    }

    public function show(Request $request, TranslationKey $translationKey): JsonResponse
    {
        return $translationKey->toResource()
            ->toResponse($request);
    }

    public function update(UpdateTranslationKeyRequest $request, TranslationKey $translationKey, UpdateTranslationKeyAction $updateTranslationKeyAction): JsonResponse
    {
        /** @var array{
         *     'key': string,
         *     'translations': array<array{
         *         'locale_id': int,
         *         'value': string,
         *     }>,
         *     'tags': array<int>
         * } $data */
        $data = $request->validated();

        $updateTranslationKeyAction($translationKey, $data);

        return CustomJsonResponse::success(
            message: 'Saved Successfully.',
            data: [
                'translation_key' => $translationKey->load('locales', 'tags')->toResource(),
            ],
            statusCode: Response::HTTP_OK,
        );
    }

    public function destroy(TranslationKey $translationKey, DestroyTranslationKeyAction $destroyTranslationKeyAction): JsonResponse
    {
        $destroyTranslationKeyAction($translationKey);

        return CustomJsonResponse::success(statusCode: Response::HTTP_NO_CONTENT);
    }
}
