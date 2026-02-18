<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\SliderController; 
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\GatewayController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\ServiceCMSController;
use App\Http\Controllers\Backend\ProductCMSController;
use App\Http\Controllers\Backend\IndustryCMSController;
use App\Http\Controllers\Backend\CaseStudyCMSController;
use App\Http\Controllers\Backend\AboutPageController;

Route::get('/', function () {
    return view('welcome');
});
 
Route::get('/dashboard', function () {
    try {
        $stats = [
            'services' => \App\Models\ServiceModel::count(),
            'active_services' => \App\Models\ServiceModel::where('is_active', 1)->count(),
            'products' => \App\Models\Product::count(),
            'active_products' => \App\Models\Product::where('is_active', 1)->count(),
            'industries' => \App\Models\Industry::count(),
            'active_industries' => \App\Models\Industry::where('is_active', 1)->count(),
            'case_studies' => \App\Models\CaseStudy::count(),
            'featured_case_studies' => \App\Models\CaseStudy::where('is_featured', 1)->count(),
        ];
        
        $recent_services = \App\Models\ServiceModel::orderBy('created_at', 'desc')->take(5)->get();
        $recent_products = \App\Models\Product::orderBy('created_at', 'desc')->take(3)->get();
        $recent_industries = \App\Models\Industry::orderBy('created_at', 'desc')->take(5)->get();
        $featured_case_studies = \App\Models\CaseStudy::where('is_featured', 1)->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.index', compact('stats', 'recent_services', 'recent_products', 'recent_industries', 'featured_case_studies'));
    } catch (\Exception $e) {
        \Log::error('Dashboard error: ' . $e->getMessage());
        return view('admin.index', [
            'stats' => [
                'services' => 0,
                'active_services' => 0,
                'products' => 0,
                'active_products' => 0,
                'industries' => 0,
                'active_industries' => 0,
                'case_studies' => 0,
                'featured_case_studies' => 0,
            ],
            'recent_services' => collect([]),
            'recent_products' => collect([]),
            'recent_industries' => collect([]),
            'featured_case_studies' => collect([]),
        ]);
    }
})->middleware(['auth', 'verified'])->name('dashboard');

 Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');

  Route::post('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');

 Route::get('/verify', [AdminController::class, 'ShowVerification'])->name('custom.verification.form');

  Route::post('/verify', [AdminController::class, 'VerificationVerify'])->name('custom.verification.verify');



Route::middleware('auth')->group(function () {

 Route::get('/admin/profile', [ProfileController::class, 'AdminProfile'])->name('admin.profile');
  Route::post('/profile/store', [ProfileController::class, 'ProfileStore'])->name('profile.store');

  Route::post('/user/password/update', [ProfileController::class, 'PasswordUpdate'])->name('user.password.update');
  
}); 

require __DIR__.'/auth.php';


Route::middleware('auth')->group(function () {

 Route::controller(SliderController::class)->group(function(){
 	Route::get('/all/slider', 'AllSlider')->name('all.slider'); 
 	Route::get('/add/slider', 'AddSlider')->name('add.slider');
 	Route::post('/store/slider', 'StoreSlider')->name('store.slider');
 	Route::get('/edit/slider/{id}', 'EditSlider')->name('edit.slider');
 	Route::post('/update/slider', 'UpdateSlider')->name('update.slider');
 	Route::get('/delete/slider/{id}', 'DeleteSlider')->name('delete.slider');

 });

  Route::controller(ServiceController::class)->group(function(){
 	Route::get('/all/service', 'AllService')->name('all.service'); 
 	Route::get('/add/service', 'AddService')->name('add.service');
 	Route::post('/store/service', 'StoreService')->name('store.service');
 	Route::get('/edit/service/{id}', 'EditService')->name('edit.service');
 	Route::post('/update/service', 'UpdateService')->name('update.service');
 	Route::get('/delete/service/{id}', 'DeleteService')->name('delete.service');

 });

    Route::controller(GatewayController::class)->group(function(){

 	Route::get('/gateway/one', 'GetWayOne')->name('gateway.one');
 	Route::post('/update/gateway/one', 'UpdateGetWayOne')->name('update.gateway.one'); 

 	Route::get('/gateway/two', 'GetWayTwo')->name('gateway.two');
 	Route::post('/update/gateway/two', 'UpdateGetWayTwo')->name('update.gateway.two');

 });


    Route::controller(TestimonialController::class)->group(function(){
 	Route::get('/all/testimonial', 'AllTestimonial')->name('all.testimonial'); 
 	Route::get('/add/testimonial', 'AddTestimonial')->name('add.testimonial');
 	Route::post('/store/testimonial', 'StoreTestimonial')->name('store.testimonial');
 	Route::get('/edit/testimonial/{id}', 'EditTestimonial')->name('edit.testimonial');
 	Route::post('/update/testimonial', 'UpdateTestimonial')->name('update.testimonial');
 	Route::get('/delete/testimonial/{id}', 'DeleteTestimonial')->name('delete.testimonial');

 });


 Route::controller(BlogController::class)->group(function(){
 	Route::get('/blog/category', 'BlogCategory')->name('blog.category'); 
 	Route::post('/blog/category/store', 'BlogCategoryStore')->name('blog.category.store');

 	Route::get('/edit/blog/category/{id}', 'EditBlogCategory');
 	Route::post('/blog/category/update', 'BlogCategoryUpdate')->name('blog.category.update');
 	Route::get('/delete/blog/category/{id}', 'DeleteBlogCategory')->name('delete.blog.category'); 

 });


 Route::controller(BlogController::class)->group(function(){
 	Route::get('/all/blog/post', 'AllBlogPost')->name('all.blog.post'); 
 	Route::get('/add/blog/post', 'AddBlogPost')->name('add.blog.post');
 	Route::post('/store/blog/post', 'StoreBlogPost')->name('store.blog.post');
 	Route::get('/edit/blog/post/{id}', 'EditBlogPost')->name('edit.blog.post');
 	Route::post('/update/blog/post', 'UpdateBlogPost')->name('update.blog.post');
 	Route::get('/delete/blog/post/{id}', 'DeleteBlogPost')->name('delete.blog.post');

 });

   Route::controller(SettingController::class)->group(function(){

 	Route::get('/site/setting', 'SiteSetting')->name('site.setting');
 	Route::post('/update/site/setting', 'UpdateSiteSetting')->name('update.site.setting');  
 });

     Route::controller(AboutPageController::class)->group(function(){

 	Route::get('/about/page', 'AboutPage')->name('about.page');
 	Route::post('/update/aboutus', 'UpdateAboutPage')->name('update.aboutus');

 	Route::get('/contact/message', 'ContactMessage')->name('contact.message');  
 });

 // New CMS Routes for Services, Products, Industries, Case Studies
 Route::controller(ServiceCMSController::class)->group(function(){
 	Route::get('/cms/services', 'index')->name('cms.services.index');
 	Route::get('/cms/services/create', 'create')->name('cms.services.create');
 	Route::post('/cms/services', 'store')->name('cms.services.store');
 	Route::get('/cms/services/{id}/edit', 'edit')->name('cms.services.edit');
 	Route::put('/cms/services/{id}', 'update')->name('cms.services.update');
 	Route::delete('/cms/services/{id}', 'destroy')->name('cms.services.destroy');
 	Route::post('/cms/services/order', 'updateOrder')->name('cms.services.order');
 	Route::post('/cms/services/{id}/toggle', 'toggleActive')->name('cms.services.toggle');
 });

 Route::controller(ProductCMSController::class)->group(function(){
 	Route::get('/cms/products', 'index')->name('cms.products.index');
 	Route::get('/cms/products/create', 'create')->name('cms.products.create');
 	Route::post('/cms/products', 'store')->name('cms.products.store');
 	Route::get('/cms/products/{id}/edit', 'edit')->name('cms.products.edit');
 	Route::put('/cms/products/{id}', 'update')->name('cms.products.update');
 	Route::delete('/cms/products/{id}', 'destroy')->name('cms.products.destroy');
 	Route::post('/cms/products/{id}/toggle', 'toggleActive')->name('cms.products.toggle');
 });

 Route::controller(IndustryCMSController::class)->group(function(){
 	Route::get('/cms/industries', 'index')->name('cms.industries.index');
 	Route::get('/cms/industries/create', 'create')->name('cms.industries.create');
 	Route::post('/cms/industries', 'store')->name('cms.industries.store');
 	Route::get('/cms/industries/{id}/edit', 'edit')->name('cms.industries.edit');
 	Route::put('/cms/industries/{id}', 'update')->name('cms.industries.update');
 	Route::delete('/cms/industries/{id}', 'destroy')->name('cms.industries.destroy');
 	Route::post('/cms/industries/{id}/toggle', 'toggleActive')->name('cms.industries.toggle');
 });

 Route::controller(CaseStudyCMSController::class)->group(function(){
 	Route::get('/cms/case-studies', 'index')->name('cms.case-studies.index');
 	Route::get('/cms/case-studies/create', 'create')->name('cms.case-studies.create');
 	Route::post('/cms/case-studies', 'store')->name('cms.case-studies.store');
 	Route::get('/cms/case-studies/{id}/edit', 'edit')->name('cms.case-studies.edit');
 	Route::put('/cms/case-studies/{id}', 'update')->name('cms.case-studies.update');
 	Route::delete('/cms/case-studies/{id}', 'destroy')->name('cms.case-studies.destroy');
 	Route::post('/cms/case-studies/{id}/toggle', 'toggleActive')->name('cms.case-studies.toggle');
 });

  
});
