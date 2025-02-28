<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\BlogController;
use App\Http\Controllers\Web\Backend\OrderController;
use App\Http\Controllers\Web\Backend\ProductController;
use App\Http\Controllers\Web\Backend\CategoryController;
use App\Http\Controllers\Web\Backend\ContactUsController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\WhyChooseController;
use App\Http\Controllers\Web\Backend\OurProcessController;
use App\Http\Controllers\Web\Backend\BlogCategoryController;
use App\Http\Controllers\Web\Backend\CmsHeroSectionController;
use App\Http\Controllers\Web\Backend\CmsWhatWeOfferController;
use App\Http\Controllers\Web\Backend\CmsWorkSectionController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::controller(BlogCategoryController::class)->group(function () {
    Route::get('/blog-category', 'index')->name('admin.blog.categories.index');
    Route::post('/blog-category/store', 'store')->name('admin.blog.categories.store');
    Route::get('/blog-category/edit/{id}', 'edit')->name('admin.blog.categories.edit');
    Route::post('/blog-category/update', 'update')->name('admin.blog.categories.update');
    Route::delete('/blog-category/destroy/{id}', 'destroy')->name('admin.blog.categories.destroy');
    Route::post('/blog-category/status/{id}', 'status')->name('admin.blog.categories.status');
});

Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('admin.blogs.index');
    Route::get('/blog/create', 'create')->name('admin.blogs.create');
    Route::post('/blog/store', 'store')->name('admin.blogs.store');
    Route::get('/blog/edit/{id}', 'edit')->name('admin.blogs.edit');
    Route::post('/blog/update/{id}', 'update')->name('admin.blogs.update');
    Route::delete('/blog/delete/{id}', 'destroy')->name('admin.blogs.delete');
    Route::post('/blog/status/{id}', 'status')->name('admin.blogs.status');
});

Route::controller(CategoryController::class)->group(function () {
    Route::get('/category', 'index')->name('admin.categories.index');
    Route::post('/category/store', 'store')->name('admin.categories.store');
    Route::get('/category/edit/{id}', 'edit')->name('admin.categories.edit');
    Route::post('/category/update', 'update')->name('admin.categories.update');
    Route::delete('/category/destroy/{id}', 'destroy')->name('admin.categories.destroy');
    Route::post('/category/status/{id}', 'status')->name('admin.categories.status');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('/product', 'index')->name('admin.products.index');
    Route::get('/product/create', 'create')->name('admin.products.create');
    Route::post('/product/store', 'store')->name('admin.products.store');
    Route::get('/product/edit/{id}', 'edit')->name('admin.products.edit');
    Route::post('/product/update/{id}', 'update')->name('admin.products.update');
    Route::delete('/product/destroy/{id}', 'destroy')->name('admin.products.destroy');
    Route::post('/product/status/{id}', 'status')->name('admin.products.status');
});

//CMS
Route::controller(CmsHeroSectionController::class)->group(function () {
    Route::get('/cms-hero-section', 'index')->name('admin.cms.hero_section.index');
    Route::post('/cms-hero-section/update', 'update')->name('admin.cms.hero_section.update');

    //About us
    Route::get('/cms-about-section', 'aboutUs')->name('admin.cms.about_section.index');
    Route::post('/cms-about-section/update', 'aboutSectionUpdate')->name('admin.cms.about_section.update');

    //Our story
    Route::get('/cms-our-story-section', 'ourStory')->name('admin.cms.our_story.index');
    Route::post('/cms-our-story-section/update', 'ourStoryUpdate')->name('admin.cms.our_story.update');

    //Our mission
    Route::get('/cms-our-mission-section', 'ourMission')->name('admin.cms.our_mission.index');
    Route::post('/cms-our-mission-section/update', 'ourMissionUpdate')->name('admin.cms.our_mission.update');

    //Our mission
    Route::get('/cms-our-vision-section', 'ourVision')->name('admin.cms.our_vision.index');
    Route::post('/cms-our-vision-section/update', 'ourVisionUpdate')->name('admin.cms.our_vision.update');

    // //What we offer
    // Route::get('/cms-what-we-offer', 'weOffer')->name('admin.cms.what_we_offer.index');
    // Route::post('/cms-what-we-offer/update', 'offerUpdate')->name('admin.cms.what_we_offer.update');


    //why choose us
    Route::get('/cms-why-choose-us', 'whyChooseUs')->name('admin.cms.why_choose_us.index');
    Route::post('/cms-why-choose-us/update', 'whyChooseUsUpdate')->name('admin.cms.why_choose_us.update');
});

Route::controller(CmsWorkSectionController::class)->group(function () {
    Route::get('/cms-work-section', 'index')->name('admin.cms.how_it_works.index');
    Route::post('/cms-work-step-1/update', 'step1')->name('admin.cms.work_step_1.update');
    Route::post('/cms-work-step-2/update', 'step2')->name('admin.cms.work_step_2.update');
    Route::post('/cms-work-step-3/update', 'step3')->name('admin.cms.work_step_3.update');
    Route::post('/cms-work-step-4/update', 'step4')->name('admin.cms.work_step_4.update');
});


Route::controller(CmsWhatWeOfferController::class)->group(function () {
    Route::get('/offer-section', 'index')->name('admin.cms.offer-section.index');
    Route::post('/custom-package/update', 'customPackage')->name('admin.cms.custom_package.update');
    Route::post('/stock-option/update', 'stockOption')->name('admin.cms.stock_option.update');
    Route::post('/sustainable-choice/update', 'sustainableChoicestockOption')->name('admin.cms.sustainable_choice.update');
});

// why choose items
Route::controller(WhyChooseController::class)->group(function () {
    Route::get('/cms-why-choose-items', 'index')->name('admin.cms.why_choose_items.index');
    Route::get('/cms-why-choose-items/create', 'create')->name('admin.cms.why_choose_items.create');
    Route::post('/cms-why-choose-items/store', 'store')->name('admin.cms.why_choose_items.store');
    Route::get('/cms-why-choose-items/edit/{id}', 'edit')->name('admin.cms.why_choose_items.edit');
    Route::post('/cms-why-choose-items/update/{id}', 'update')->name('admin.cms.why_choose_items.update');
    Route::delete('/cms-why-choose-items/destroy/{id}', 'destroy')->name('admin.cms.why_choose_items.destroy');
    Route::post('/cms-why-choose-items/status/{id}', 'status')->name('admin.cms.why_choose_items.status');
});

//our process
Route::controller(OurProcessController::class)->group(function () {
   Route::get('/cms-our-process', 'index')->name('admin.cms.our_process.index');
   Route::post('/cms-process-1/update', 'process1')->name('admin.cms.process_1.update');
   Route::post('/cms-process-2/update', 'process2')->name('admin.cms.process_2.update');
   Route::post('/cms-process-3/update', 'process3')->name('admin.cms.process_3.update');
   Route::post('/cms-process-finel/update', 'processFinal')->name('admin.cms.process_final.update');
});

//order status
Route::controller(OrderController::class)->group(function () {
    Route::get('/orders', 'index')->name('orders.index'); 
    Route::post('/order/status/{id}','changeStatus')->name('orders.status');
    Route::get('/order/show/{id}', 'show')->name('order.show');
    Route::delete('/order/destroy/{id}', 'destroy')->name('orders.destroy');

    Route::get('/order/invoice/{id}', 'invoice')->name('orders.invoice');
    Route::post('/order/invoice/store/{id}', 'store')->name('orders.invoice.store');
});

//contacts Routes
Route::controller(ContactUsController::class)->group(function () {
    Route::get('/contact-us', 'index')->name('admin.contacts.index');
    Route::delete('/contact-us/destroy/{id}', 'destroy')->name('admin.contacts.delete');
    Route::get('/contact-us/show/{id}', 'show')->name('admin.contacts.view');
});

   
