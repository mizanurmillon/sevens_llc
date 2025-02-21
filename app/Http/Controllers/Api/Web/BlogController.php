<?php
namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;

class BlogController extends Controller
{
    use ApiResponse;
    public function getBlog()
    {
        $data = Blog::select('id', 'title', 'slug','image', 'created_at')
            ->where('status', 'active')
            ->get();

        if ($data->isEmpty()) {
            return $this->error('Blog not found', 404);
        }

        // Format created_date for each blog
        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d, Y');
        });

        return $this->success($data, 'Blog fetch successful!', 200);
    }

    public function getSingleBlog($slug)
    {
        $data = Blog::where('slug', $slug)->first();

        if (! $data) {
            return $this->error('Blog not found', 404);
        }

        // Format created_date
        $data->created_date = $data->created_at->format('F d, Y');

        return $this->success($data, 'Blog fetch successful!', 200);
    }

    public function getRecentBlogs()
    {
        $data = Blog::select('id', 'title', 'slug','image', 'created_at')
            ->where('status', 'active')
            ->limit(3)
            ->latest()
            ->get();

        if ($data->isEmpty()) {
            return $this->error('Blog not found', 404);
        }

        // Format created_date for each blog
        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d, Y');
        });

        return $this->success($data, 'Blog fetch successful!', 200);
    }

}
