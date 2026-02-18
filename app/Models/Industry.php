<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Industry extends Model
{
    use HasFactory;

    protected $table = 'cms_industries';

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'icon',
        'challenges',
        'solutions',
        'applicable_products',
        'applicable_services',
        'case_studies',
        'meta_data',
        'order',
        'is_active'
    ];

    protected $casts = [
        'challenges' => 'array',
        'solutions' => 'array',
        'applicable_products' => 'array',
        'applicable_services' => 'array',
        'case_studies' => 'array',
        'meta_data' => 'array',
        'is_active' => 'boolean',
    ];
}
