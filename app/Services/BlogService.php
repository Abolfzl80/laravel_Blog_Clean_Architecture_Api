<?php

namespace App\Services;

use App\Repositories\BlogRepostory;
use Illuminate\Support\Facades\Storage;
use App\Models\Blog;
use Illuminate\Support\Facades\Cache;
use App\Jobs\CacheBlogList;

class BlogService
{
    protected $BlogRepo;

    public function  __construct(BlogRepostory $BlogRepo)
    {
        $this->BlogRepo = $BlogRepo; 
    }

    public function allblogs($search = null)
    {
        $cachekey = $search ? 'blog_search' . md5($search) : 'blog_all';
        if(Cache::has($cachekey)){
            return Cache::get($cachekey);
        }
        dispatch(new CacheBlogList($search));
        return $search ? $this->BlogRepo->search($search) : $this->BlogRepo->all();
    }

    public function createblog(array $blog, $search = null)
    {
        $blog['user_id'] = auth()->id();
        if(request()->hasFile('file')){
            $blog['file'] = request()->file('file')->store('files', 'public');
        }
        Cache::forget('blogs_all');
        if($search && Cache::has($key = 'blog_search' . md5($search))){
            Cache::forget($key);
        }
        return $this->BlogRepo->create($blog);
    }

    public function updateblog(array $data, Blog $blog, $search = null)
    {
        Cache::forget('blogs_all');
        if($search && Cache::has($key = 'blog_search' . md5($search))){
            Cache::forget($key);
        }
        return $this->BlogRepo->edit($data, $blog);
    }

    public function seenblog($id)
    {
        return $this->BlogRepo->show($id);
    }

    public function destroy(Blog $blog, $search = null)
    {
        if($blog->file && Storage::disk('public')->exists($blog->file)){
            Storage::disk('public')->delete($blog->file);
        }
        Cache::forget('blogs_all');
        if($search && Cache::has($key = 'blog_search' . md5($search))){
            Cache::forget($key);
        }
        return $this->BlogRepo->delete($blog);
    }

}