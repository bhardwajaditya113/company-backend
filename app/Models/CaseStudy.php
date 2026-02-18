<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaseStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'industry',
        'featured_image',
        'challenge',
        'solution',
        'results',
        'metrics',
        'technologies',
        'services_used',
        'products_used',
        'meta_data',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'metrics' => 'array',
        'technologies' => 'array',
        'services_used' => 'array',
        'products_used' => 'array',
        'meta_data' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function services()
    {
        return $this->belongsToMany(ServiceModel::class, 'case_study_service');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'case_study_product');
    }
}
