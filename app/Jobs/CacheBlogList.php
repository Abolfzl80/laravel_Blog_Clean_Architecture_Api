<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Repositories\BlogRepostory;
use Illuminate\Support\Facades\Cache;

class CacheBlogList implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels, Dispatchable;

    protected $search;
    /**
     * Create a new job instance.
     */
    public function __construct($search = null)
    {
        $this->search = $search;
    }

    /**
     * Execute the job.
     */
    public function handle(BlogRepostory $rep): void
    {
        $cachekey = $this->search ? 'blog_search' . md5($this->search) : 'blog_all';
        $data = $this->search ? $rep->search($this->search) : $rep->all();
        Cache::put($cachekey, $data, now()->addMinutes(10));
    }
}
