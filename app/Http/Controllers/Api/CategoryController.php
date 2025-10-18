<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CategoryService;
use App\Http\Requests\CCRequest;
use App\Http\Resources\CategoryResource;
use App\Policies\CategoryPolicy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Category;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    protected $CategorySer;

    public function __construct(CategoryService $CategorySer)
    {
        $this->CategorySer = $CategorySer;
    }

    public function index()
    {
        $category = $this->CategorySer->allCategory();
        return response()->json($category);
    }

    public function store(CCRequest $request)
    {
        try{
            $this->authorize('is_admin', Category::class);
            $category = $this->CategorySer->craeteCategory($request->validated());
            return response()->json([
                'New Category Created Successed!' 
            ], 201);

        }catch(\Exception $e){
            return response()->json(['Error' => "$e"]);
        }
    }

    public function delete($id)
    {
        try{
            $this->authorize('is_admin', Category::class);
            $category = $this->CategorySer->deleteCategory($id);
            return response()->json([
                'Category Deleted Successed!', 
            ]);
        }catch(\Exception $e){
            return response()->json(['Error' => "$e"]);
        }   
    }
}
