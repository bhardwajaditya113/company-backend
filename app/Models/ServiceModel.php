<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceModel extends Model
{
    use HasFactory;

    protected $table = 'cms_services';

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'icon',
        'offerings',
        'benefits',
        'case_studies',
        'meta_data',
        'order',
        'is_active'
    ];

    protected $casts = [
        'offerings' => 'array',
        'benefits' => 'array',
        'case_studies' => 'array',
        'meta_data' => 'array',
        'is_active' => 'boolean',
    ];

    public function caseStudies()
    {
        return $this->belongsToMany(CaseStudy::class, 'case_study_service');
    }
}
