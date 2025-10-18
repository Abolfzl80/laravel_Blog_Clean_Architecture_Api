<?php

namespace App\Repositories;

use App\Models\Category;
use App\Http\Resources\CategoryResource;

class CategoryRepostory
{
    public function all()
    {
        return CategoryResource::collection(Category::all());
    }

    public function create(array $category)
    {
        return Category::create($category);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return $category;
    }
}