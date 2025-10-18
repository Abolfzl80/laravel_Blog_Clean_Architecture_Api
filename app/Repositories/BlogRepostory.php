<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Http\Resources\BlogResource;

class BlogRepostory
{

    public function all()
    {
        return BlogResource::collection(Blog::all());
    }

    public function create(array $blog)
    {
        return Blog::create($blog);
    }

    public function edit(array $data, Blog $blog)
    {
        $blog->update($data);
        return $blog;
    }

    public function show($id)
    {
        return Blog::findOrFail($id);
    }

    public function delete(Blog $blog)
    {
        return $blog->delete();
    }

    public function search($search)
    {
        return Blog::where('title', 'like', "%{$search}%")->get();
    }
}