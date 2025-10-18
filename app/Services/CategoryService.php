<?php

namespace App\Services;

use App\Repositories\CategoryRepostory;

class CategoryService
{
    protected $CategoryRepo;

    public function __construct(CategoryRepostory $CategoryRepo)
    {
        $this->CategoryRepo = $CategoryRepo;
    }

    public function allCategory()
    {
        return $this->CategoryRepo->all();
    }    

    public function craeteCategory(array $category)
    {
        $category['user_id'] = auth()->id();
        return $this->CategoryRepo->create($category);
    }

    public function deleteCategory($id)
    {
        $cate = $this->CategoryRepo->destroy($id);
        return $cate;
    }
}