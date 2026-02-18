<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Backend\SliderController; 
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\GatewayController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\AboutPageController;
use App\Http\Controllers\Api\ContentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// New CMS API Endpoints
Route::prefix('v2')->group(function () {
    // Services
    Route::get('/services', [ContentController::class, 'getAllServices']);
    Route::get('/services/{slug}', [ContentController::class, 'getServiceBySlug']);
    
    // Products
    Route::get('/products', [ContentController::class, 'getAllProducts']);
    Route::get('/products/{slug}', [ContentController::class, 'getProductBySlug']);
    
    // Industries
    Route::get('/industries', [ContentController::class, 'getAllIndustries']);
    Route::get('/industries/{slug}', [ContentController::class, 'getIndustryBySlug']);
    
    // Case Studies
    Route::get('/case-studies', [ContentController::class, 'getAllCaseStudies']);
    Route::get('/case-studies/featured', [ContentController::class, 'getFeaturedCaseStudies']);
    Route::get('/case-studies/{slug}', [ContentController::class, 'getCaseStudyBySlug']);
    
    // Home Page Data
    Route::get('/home', [ContentController::class, 'getHomePageData']);
    
    // Manual seeder trigger (for development/debugging)
    Route::post('/seed-competitor-data', function() {
        try {
            Artisan::call('db:seed', ['--class' => 'CompetitorDataSeeder', '--force' => true]);
            return response()->json([
                'success' => true,
                'message' => 'CompetitorDataSeeder executed successfully',
                'output' => Artisan::output()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Seeder failed',
                'error' => $e->getMessage()
            ], 500);
        }
    });
    
    // Check database tables and data
    Route::get('/check-database', function() {
        try {
            $servicesCount = \App\Models\ServiceModel::count();
            $productsCount = \App\Models\Product::count();
            $industriesCount = \App\Models\Industry::count();
            $caseStudiesCount = \App\Models\CaseStudy::count();
            
            // Check if tables exist by trying to query
            $tablesExist = true;
            try {
                \App\Models\ServiceModel::first();
            } catch (\Exception $e) {
                $tablesExist = false;
            }
            
            return response()->json([
                'success' => true,
                'tables_exist' => $tablesExist,
                'counts' => [
                    'services' => $servicesCount,
                    'products' => $productsCount,
                    'industries' => $industriesCount,
                    'case_studies' => $caseStudiesCount,
                ],
                'database_file' => database_path('database.sqlite'),
                'file_exists' => file_exists(database_path('database.sqlite')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    });
    
    // Check admin user and create if needed
    Route::get('/check-admin-user', function() {
        try {
            $admin = \App\Models\User::where('email', 'admin@infinityloop.com')->first();
            
            if (!$admin) {
                // Create admin user
                $admin = \App\Models\User::create([
                    'name' => 'Admin User',
                    'email' => 'admin@infinityloop.com',
                    'password' => \Illuminate\Support\Facades\Hash::make('Admin@123456'),
                    'email_verified_at' => now()
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Admin user created',
                    'user' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                        'email_verified' => $admin->email_verified_at ? true : false
                    ]
                ]);
            }
            
            // Test password
            $passwordCorrect = \Illuminate\Support\Facades\Hash::check('Admin@123456', $admin->password);
            
            return response()->json([
                'success' => true,
                'message' => 'Admin user exists',
                'user' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'email_verified' => $admin->email_verified_at ? true : false,
                    'password_correct' => $passwordCorrect
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    });
});

// Legacy API Endpoints (keep for backward compatibility)
/// Slider api //
Route::get('/sliders',[SliderController::class, 'ApiAllSlider']);

/// Service api //
Route::get('/services',[ServiceController::class, 'AllServices']);
Route::get('/service/{slug}',[ServiceController::class, 'getServiceBySlug']);

///  one api //
Route::get('/gatewayone',[GatewayController::class, 'ApiGatewayOne']);
///  Two api //
Route::get('/gatewaytwo',[GatewayController::class, 'ApiGatewayTwo']);

///  Testimonial api //
Route::get('/gettestimonial',[TestimonialController::class, 'ApiGetTestimonial']);

///  Blog Category api //
Route::get('/blogcat',[BlogController::class, 'ApiBlogCat']);

///  Blog Post api //
Route::get('/allblog',[BlogController::class, 'ApiAllBlog']);
Route::get('/allblog/{slug}',[BlogController::class, 'ApiAllBlogSlug']);
Route::get('/category/{category_id}/blogs',[BlogController::class, 'getBlogsByCategory']);

///  Sitesetting api //
Route::get('/sitesetting',[SettingController::class, 'ApiSiteSetting']);

///  Aboutus api //
Route::get('/aboutpage',[AboutPageController::class, 'ApiAboutPage']);
///  Add Contact Api //
Route::post('/contact',[AboutPageController::class, 'ContactSubmit']);




