<?php

namespace App\Http\Controllers\Api\Web;

use App\Enum\Page;
use App\Models\Cms;
use App\Enum\Section;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomePageController extends Controller
{
    use ApiResponse;
    public function getHome()
    {
        $query = Cms::where('page_name', Page::HOME)->where('status', 'active');
        foreach (Section::getHome() as $key => $section) {
            $cms[$key] = (clone $query)->where('section_name', $key)->latest()->take($section['item'])->{$section['type']}();
        }
        if ($cms == null) {
            return $this->error([], 'Home Page Content not found', 200);
        }
        return $this->success($cms, 'Home Page Content fetch Successful!', 200);
    }

    public function getAbout()
    {
        $query = Cms::where('page_name', Page::ABOUT_US)->where('status', 'active');
        foreach (Section::getAboutUs() as $key => $section) {
            $cms[$key] = (clone $query)->where('section_name', $key)->latest()->take($section['item'])->{$section['type']}();
        }
        if ($cms == null) {
            return $this->error([], 'About Page Content not found', 200);
        }
        return $this->success($cms, 'About Page Content fetch Successful!', 200);
    }
}