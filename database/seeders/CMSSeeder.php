<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceModel;
use App\Models\Product;
use App\Models\Industry;

class CMSSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Services
        $services = [
            [
                'name' => 'Consulting & Strategy',
                'slug' => 'consulting-strategy',
                'tagline' => 'Transform your business with expert guidance',
                'description' => 'Strategic consulting services to help you navigate digital transformation, optimize operations, and achieve sustainable growth.',
                'icon' => 'lightbulb',
                'offerings' => ['Digital Transformation Strategy', 'IT Strategy & Roadmapping', 'Target Operating Model Design', 'Business Process Optimization', 'Change Management', 'Technology Advisory'],
                'benefits' => ['Accelerated time to market', 'Reduced operational costs', 'Enhanced competitive advantage', 'Data-driven decision making'],
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'Cloud & Infrastructure',
                'slug' => 'cloud-infrastructure',
                'tagline' => 'Modernize and scale with cloud excellence',
                'description' => 'Comprehensive cloud services including migration, modernization, and managed operations across AWS, Azure, and GCP.',
                'icon' => 'cloud',
                'offerings' => ['Cloud Migration & Adoption', 'Cloud-Native Development', 'DevOps & CI/CD', 'Infrastructure as Code', 'Cloud Security & Compliance', 'FinOps & Cost Optimization', 'Hybrid & Multi-Cloud', 'SRE & Platform Engineering'],
                'benefits' => ['99.9%+ uptime guarantee', '30-50% cost optimization', '10x faster deployments', 'Enterprise-grade security'],
                'order' => 2,
                'is_active' => true
            ],
            [
                'name' => 'Application Development & Modernization',
                'slug' => 'application-services',
                'tagline' => 'Build, modernize, and maintain world-class applications',
                'description' => 'End-to-end application services from custom development to legacy modernization and ongoing support.',
                'icon' => 'code',
                'offerings' => ['Custom Application Development', 'Legacy Modernization', 'API Development & Integration', 'Microservices Architecture', 'Quality Engineering & Testing', 'Application Maintenance & Support', 'Mobile App Development', 'Progressive Web Apps'],
                'benefits' => ['Faster feature delivery', 'Improved user experience', 'Reduced technical debt', 'Scalable architecture'],
                'order' => 3,
                'is_active' => true
            ],
            [
                'name' => 'Data, AI & Automation',
                'slug' => 'data-ai-automation',
                'tagline' => 'Unlock insights and automate with AI',
                'description' => 'Advanced analytics, artificial intelligence, and intelligent automation solutions to drive business outcomes.',
                'icon' => 'brain',
                'offerings' => ['Data Platform Engineering', 'Business Intelligence & Analytics', 'Machine Learning & AI', 'Generative AI Solutions', 'Data Governance & MDM', 'RPA & Intelligent Automation', 'Predictive Analytics', 'AI/ML Model Operations'],
                'benefits' => ['Data-driven decision making', '40-60% process automation', 'Real-time insights', 'Predictive capabilities'],
                'order' => 5,
                'is_active' => true
            ],
            [
                'name' => 'Cybersecurity',
                'slug' => 'cybersecurity',
                'tagline' => 'Protect your digital assets with advanced security',
                'description' => 'Comprehensive cybersecurity services including advisory, implementation, and managed security operations.',
                'icon' => 'shield',
                'offerings' => ['Security Strategy & Advisory', 'Identity & Access Management', 'Cloud Security', 'Application Security', 'SOC & Managed Detection', 'Incident Response', 'Compliance & GRC', 'Security Testing & Audits'],
                'benefits' => ['24/7 threat monitoring', 'Regulatory compliance', 'Reduced security incidents', 'Enhanced brand trust'],
                'order' => 6,
                'is_active' => true
            ],
        ];

        foreach ($services as $service) {
            ServiceModel::create($service);
        }

        // Seed Products
        $products = [
            [
                'name' => 'Directory Listing Platform',
                'slug' => 'directory-listing',
                'tagline' => 'Connect businesses with customers through powerful local search',
                'description' => 'A comprehensive directory listing solution that helps businesses get discovered, manage their online presence, and engage with customers.',
                'category' => 'B2B/B2C Marketplace',
                'icon' => 'map-pin',
                'features' => [
                    ['name' => 'Smart Listings', 'description' => 'Multi-tier verification, rich profiles, booking & appointments, real-time analytics'],
                    ['name' => 'Review Management', 'description' => 'Collect, moderate, and respond to reviews with AI-powered sentiment analysis'],
                ],
                'segments' => ['City & regional directories', 'Industry-specific portals', 'Franchise networks'],
                'competitors' => ['Google Business Profile', 'Yelp', 'Justdial'],
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'Job Portal & Recruitment Platform',
                'slug' => 'job-portal',
                'tagline' => 'Connect talent with opportunity',
                'description' => 'A complete recruitment ecosystem with job postings, candidate management, assessments, and AI-powered matching.',
                'category' => 'HR & Talent',
                'icon' => 'briefcase',
                'features' => [
                    ['name' => 'Smart Job Matching', 'description' => 'AI-powered candidate-job matching with skill graphs'],
                    ['name' => 'ATS Integration', 'description' => 'Seamless integration with major ATS systems'],
                ],
                'segments' => ['Niche job boards', 'Staffing firms', 'Enterprise career sites'],
                'competitors' => ['LinkedIn Jobs', 'Indeed', 'Glassdoor'],
                'order' => 2,
                'is_active' => true
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Seed Industries
        $industries = [
            [
                'name' => 'Banking & Financial Services',
                'slug' => 'banking-financial-services',
                'tagline' => 'Digital transformation for the financial sector',
                'description' => 'Comprehensive solutions for banks, capital markets, insurance, and fintech companies.',
                'icon' => 'building-columns',
                'challenges' => ['Legacy system modernization', 'Regulatory compliance', 'Customer experience transformation'],
                'solutions' => ['Core banking transformation', 'Digital banking platforms', 'Risk & compliance automation'],
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'Healthcare & Life Sciences',
                'slug' => 'healthcare-life-sciences',
                'tagline' => 'Innovative solutions for better health outcomes',
                'description' => 'Digital health, hospital systems, pharma, and medical device solutions.',
                'icon' => 'heart-pulse',
                'challenges' => ['Patient experience & engagement', 'Interoperability & data exchange'],
                'solutions' => ['Electronic health records (EHR)', 'Telehealth platforms'],
                'order' => 2,
                'is_active' => true
            ],
        ];

        foreach ($industries as $industry) {
            Industry::create($industry);
        }

        $this->command->info('CMS data seeded successfully!');
    }
}
