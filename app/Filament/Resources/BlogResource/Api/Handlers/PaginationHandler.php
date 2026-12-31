<?php
namespace App\Filament\Resources\BlogResource\Api\Handlers;

use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use App\Filament\Resources\BlogResource;

class PaginationHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = BlogResource::class;
    public static bool $public = true;


    public function handler()
    {
        // The public API only returns published posts, never drafts.
        $query = static::getEloquentQuery()->where('is_published', true);
        $model = static::getModel();

        $query = QueryBuilder::for($query)
        ->allowedSorts($model::getAllowedSorts() ?? [])
        ->allowedFilters($model::getAllowedFilters() ?? [])
        ->allowedIncludes($model::getAllowedIncludes() ?? [])
        ->paginate(10)
        ->appends(request()->query());

        return static::getApiTransformer()::collection($query);
    }
}
