<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BlogService;
use App\Http\Requests\CBRequest;
use App\Http\Requests\UBRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Blog;

class BlogController extends Controller
{
    use AuthorizesRequests;
    protected $BlogSer;

    public function __construct(BlogService $BlogSer)
    {
        $this->BlogSer = $BlogSer;
    }

    public function index()
    {
        $search = request()->get('search');
        $blogs = $this->BlogSer->allblogs($search);
        return response()->json($blogs);
    }

    public function store(CBRequest $request)
    {
        try{
            $blog = $this->BlogSer->createblog($request->validated());
            return response()->json([
                'message' => 'Created Successed New Blog',
            ], 201);
        }catch(\Exception $e){
            return response()->json(['Error' => "$e"]);
        }
    }

    public function update(UBRequest $request, $id)
    {
        try{
            $blog = $this->BlogSer->seenblog($id);
            $this->authorize('update', $blog);
            $blog = $this->BlogSer->updateblog($request->validated(), $blog);
            return response()->json([
                'message' => 'Successed Updated Blog',
            ]);
        }catch(\Exception $e){
            return response()->json(['Error' => "$e"]);
        }
    }

    public function show($id)
    {
        try{
            $blog = $this->BlogSer->seenblog($id);
            return response()->json($blog);
        }catch(\Exception $e){
            return response()->json(['Error', '404 Error Not Found!']);
        }
 
    }

    public function delete($id)
    {
        try{
            $blog = $this->BlogSer->seenblog($id);
            $this->authorize('delete', $blog);
            $blog = $this->BlogSer->destroy($blog);
            return response()->json([
                'message' => 'Successed Deleted Blog',
            ]);
        }catch(\Exception $e){
            return response()->json(['Error', '404 Error Not Found!']);
        }
    }
}
