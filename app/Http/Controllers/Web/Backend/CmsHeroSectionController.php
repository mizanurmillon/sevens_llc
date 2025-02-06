<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\Page;
use App\Models\Cms;
use App\Enum\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CmsHeroSectionController extends Controller
{
    public function index()
    {
        $hero_section = Cms::where('page_name', Page::HOME->value)->where('section_name',Section::HERO_SECTION->value)->first();
        return view('backend.layouts.cms.hero-section.index', compact('hero_section'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'required|string',
            'image_url'  => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);
       
        $hero_section = Cms::where('page_name', Page::HOME->value)->where('section_name',Section::HERO_SECTION->value)->first();
        

        if($request->hasFile('image_url')) {
            if($hero_section->image_url) {
                $image_path = public_path($hero_section->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            $image = $request->file('image_url');
            $imageName = uploadImage($image, 'cms/hero-section');
        } else {
            $imageName = $hero_section->image_url;
        }

        try {
            CMS::updateOrCreate(
                [
                    'page_name' => Page::HOME->value,
                    'section_name' => Section::HERO_SECTION->value,
                ],
                [
                    'page_name' => Page::HOME->value,
                    'section_name' => Section::HERO_SECTION->value,
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'description' => $request->description,
                    'image_url' => $imageName
                ]
            );

            return redirect()->back()->with('t-success', 'Home Banner updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        
    }

    public function whyChooseUs()
    {
        $why_choose_us = Cms::where('page_name', Page::HOME->value)->where('section_name',Section::WHY_CHOOSE_US->value)->first();
        return view('backend.layouts.cms.why-choose-us.index', compact('why_choose_us'));
    }

    public function whyChooseUsUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url'  => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);
       
        $why_choose_us = Cms::where('page_name', Page::HOME->value)->where('section_name',Section::WHY_CHOOSE_US->value)->first();

        if($request->hasFile('image_url')) {
            if($why_choose_us->image_url) {
                $image_path = public_path($why_choose_us->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            $image = $request->file('image_url');
            $imageName = uploadImage($image, 'cms/why-choose-us');
        } else {
            $imageName = $why_choose_us->image_url;
        }

        try {
            CMS::updateOrCreate(
                [
                    'page_name' => Page::HOME->value,
                    'section_name' => Section::WHY_CHOOSE_US->value,
                ],
                [
                    'page_name' => Page::HOME->value,
                    'section_name' => Section::WHY_CHOOSE_US->value,
                    'title' => $request->title,
                    'description' => $request->description,
                    'image_url' => $imageName
                ]
            );

            return redirect()->back()->with('t-success', 'Why Choose Us updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        
    }
}
