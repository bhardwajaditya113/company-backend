<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'cms_products';

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'category',
        'icon',
        'hero_image',
        'features',
        'services',
        'pricing',
        'segments',
        'competitors',
        'case_studies',
        'meta_data',
        'order',
        'is_active'
    ];

    protected $casts = [
        'features' => 'array',
        'services' => 'array',
        'pricing' => 'array',
        'segments' => 'array',
        'competitors' => 'array',
        'case_studies' => 'array',
        'meta_data' => 'array',
        'is_active' => 'boolean',
    ];

    public function caseStudies()
    {
        return $this->belongsToMany(CaseStudy::class, 'case_study_product');
    }
}
