<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ProductSort;
use App\Http\Requests\ProductIndexRequest;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * @param ProductIndexRequest $request
     * @return JsonResponse
     */
    public function index(ProductIndexRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $products = Product::query()
            ->select([
                'id',
                'name',
                'price',
                'category_id',
                'in_stock',
                'rating',
                'created_at',
                'updated_at',
            ]);

        if ($request->filled('q')) {
            $nameSearch = (string)$request->string('q')->trim();
            if ($nameSearch !== '') {
                $this->applyNameSearchFilter($products, $nameSearch);
            }
        }

        if ($request->filled('price_from')) {
            $products->where('price', '>=', $validated['price_from']);
        }

        if ($request->filled('price_to')) {
            $products->where('price', '<=', $validated['price_to']);
        }

        if ($request->filled('category_id')) {
            $products->where('category_id', $validated['category_id']);
        }

        if ($request->has('in_stock')) {
            $products->where('in_stock', $request->boolean('in_stock'));
        }

        if ($request->filled('rating_from')) {
            $products->where('rating', '>=', $validated['rating_from']);
        }

        $sort = ProductSort::from($request->input('sort', ProductSort::Newest->value));

        $products = match ($sort) {
            ProductSort::PriceAsc => $products->orderBy('price')->orderBy('id'),
            ProductSort::PriceDesc => $products->orderByDesc('price')->orderByDesc('id'),
            ProductSort::RatingDesc => $products->orderByDesc('rating')->orderByDesc('id'),
            ProductSort::Newest => $products->orderByDesc('created_at')->orderByDesc('id'),
        };

        $perPage = $request->integer('per_page', 20);

        return response()->json(
            $products
                ->paginate($perPage)
                ->withQueryString()
        );
    }

    /**
     * @param Builder $products
     * @param string $nameSearch
     * @return void
     */
    private function applyNameSearchFilter(Builder $products, string $nameSearch): void
    {
        $escapeCharacter = '/';

        $escapedSearch = strtr($nameSearch, [
            $escapeCharacter => $escapeCharacter . $escapeCharacter,
            '%' => $escapeCharacter . '%',
            '_' => $escapeCharacter . '_',
        ]);
        $likePattern = '%' . $escapedSearch . '%';

        $products->whereRaw(
            "name ILIKE ? ESCAPE '$escapeCharacter'",
            [$likePattern]
        );
    }
}
