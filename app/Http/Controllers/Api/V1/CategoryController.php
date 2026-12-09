<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CategoryStoreRequest;
use App\Http\Requests\Api\V1\CategoryUpdateRequest;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Category;
use App\Http\Requests\Api\V1\CategoryIndexRequest;

class CategoryController extends Controller
{
    public function index(CategoryIndexRequest $request)
    {
        $this->authorize('viewAny', Category::class);

        $query = Category::withCount('jobOffers');

        if ($request->validated('q')) {
            $search = $request->validated('q');

            $query->where(function ($subquery) use ($search) {
                $subquery->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%");
            });
        }

        $sort = $request->validated('sort', 'name');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        $categories = $query
            ->orderBy($column, $direction)
            ->paginate($request->validated('per_page', 10))
            ->withQueryString();

        return CategoryResource::collection($categories);
    }

    public function store(CategoryStoreRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = Category::create($request->validated());

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Category $category)
    {
        $this->authorize('view', $category);

        $category->loadCount('jobOffers');

        return new CategoryResource($category);
    }

    public function update(
        CategoryUpdateRequest $request,
        Category $category
    ) {
        $this->authorize('update', $category);

        $category->update($request->validated());

        $category->loadCount('jobOffers');

        return new CategoryResource($category);
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->noContent();
    }
}
