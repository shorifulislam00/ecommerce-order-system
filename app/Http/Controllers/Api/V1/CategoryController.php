<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\CategoryRequest;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $categories = Category::with(['parent', 'children'])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->get();

        return $this->success(CategoryResource::collection($categories));
    }

    public function show(Category $category): JsonResponse
    {
        return $this->success(new CategoryResource($category->load(['parent', 'children'])));
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        // Authorization check - only admin can create categories
        if (!auth()->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $category = Category::create($request->validated());

        return $this->created(new CategoryResource($category));
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        // Authorization check - only admin can update categories
        if (!auth()->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $category->update($request->validated());

        return $this->success(new CategoryResource($category));
    }

    public function destroy(Category $category): JsonResponse
    {
        // Authorization check - only admin can delete categories
        if (!auth()->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $category->delete();

        return $this->noContent();
    }
}