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

    public function getWorks()
    {
        $data = Cms::where('page_name', Page::HOME)
        ->whereIn('section_name', [
            Section::WORKS_STEP_1,
            Section::WORKS_STEP_2,
            Section::WORKS_STEP_3,
            Section::WORKS_STEP_4
        ])
        ->where('status', 'active')
        ->get();

        return $this->success($data, 'Work Page Content fetch Successful!', 200);
    }

    public function getProcess()
    {
        $data = Cms::where('page_name', Page::ABOUT_US)
        ->whereIn('section_name', [
            Section::PROCESS_1,
            Section::PROCESS_2,
            Section::PROCESS_3,
            Section::PROCESS_FINAL
        ])
        ->where('status', 'active')
        ->get();
        return $this->success($data, 'Process Page Content fetch Successful!', 200);
    }

    public function getWhatWeOffer()
    {
        $data = Cms::where('page_name', Page::ABOUT_US)
        ->whereIn('section_name', [
            Section::CUSTOM_PACKAGE,
            Section::STOCK_OPTION,
            Section::SUSTAINABLE_CHOICE,
        ])
        ->where('status', 'active')
        ->get();

        return $this->success($data, 'What We Offer Page Content fetch Successful!', 200);
    }
    
}