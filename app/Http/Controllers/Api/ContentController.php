<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceModel;
use App\Models\Product;
use App\Models\Industry;
use App\Models\CaseStudy;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // Services
    public function getAllServices()
    {
        $services = ServiceModel::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return response()->json($services);
    }

    public function getServiceBySlug($slug)
    {
        $service = ServiceModel::where('slug', $slug)
            ->where('is_active', true)
            ->first();
        
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        
        return response()->json($service);
    }

    // Products
    public function getAllProducts()
    {
        $products = Product::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return response()->json($products);
    }

    public function getProductBySlug($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->first();
        
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json($product);
    }

    // Industries
    public function getAllIndustries()
    {
        $industries = Industry::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return response()->json($industries);
    }

    public function getIndustryBySlug($slug)
    {
        $industry = Industry::where('slug', $slug)
            ->where('is_active', true)
            ->first();
        
        if (!$industry) {
            return response()->json(['message' => 'Industry not found'], 404);
        }
        
        return response()->json($industry);
    }

    // Case Studies
    public function getAllCaseStudies()
    {
        $caseStudies = CaseStudy::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($caseStudies);
    }

    public function getFeaturedCaseStudies()
    {
        $caseStudies = CaseStudy::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
        
        return response()->json($caseStudies);
    }

    public function getCaseStudyBySlug($slug)
    {
        $caseStudy = CaseStudy::where('slug', $slug)
            ->where('is_active', true)
            ->first();
        
        if (!$caseStudy) {
            return response()->json(['message' => 'Case study not found'], 404);
        }
        
        return response()->json($caseStudy);
    }

    // Home page data
    public function getHomePageData()
    {
        $data = [
            'services' => ServiceModel::where('is_active', true)->orderBy('order')->limit(11)->get(),
            'products' => Product::where('is_active', true)->orderBy('order')->limit(9)->get(),
            'industries' => Industry::where('is_active', true)->orderBy('order')->limit(10)->get(),
            'featuredCaseStudies' => CaseStudy::where('is_active', true)->where('is_featured', true)->limit(3)->get(),
            'stats' => [
                ['label' => 'Years of Excellence', 'value' => '15+', 'icon' => 'award'],
                ['label' => 'Global Clients', 'value' => '500+', 'icon' => 'globe'],
                ['label' => 'Expert Team', 'value' => '2000+', 'icon' => 'users'],
                ['label' => 'Success Rate', 'value' => '98%', 'icon' => 'trending-up'],
            ]
        ];

        return response()->json($data);
    }
}
