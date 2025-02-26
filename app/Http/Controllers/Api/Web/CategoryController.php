<?php

namespace App\Http\Controllers\Api\Web;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    use ApiResponse;
    
    public function getCategories(Request $request)
    {
        $data = Category::where('status', 'active')->get();

        if ($data->isEmpty()) {
            return $this->error('Category not found', 404);
        }

        return $this->success($data, 'Category fetch successful!', 200);
    }
}
