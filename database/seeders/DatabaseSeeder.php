<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, HeroSection, Service, BlogCategory, Tag, BlogPost, TeamMember, Testimonial, Setting};

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // ── Admin User ───────────────────────────────────────────────
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@ainexus.com',
            'password' => Hash::make('password'),
        ]);

        // ── Settings ─────────────────────────────────────────────────
        $settings = [
            'site_name'        => 'AI Nexus',
            'site_tagline'     => 'Future of Artificial Intelligence',
            'site_email'       => 'hello@ainexus.com',
            'site_phone'       => '+1 (555) 000-0000',
            'site_address'     => '123 Silicon Valley, CA 94025',
            'twitter'          => 'https://twitter.com/ainexus',
            'linkedin'         => 'https://linkedin.com/company/ainexus',
            'github'           => 'https://github.com/ainexus',
            'seo_title'        => 'AI Nexus — Future of Artificial Intelligence',
            'seo_description'  => 'We build intelligent AI solutions for modern businesses.',
            'seo_keywords'     => 'artificial intelligence, machine learning, AI solutions, deep learning, NLP',
        ];
        foreach ($settings as $k => $v) Setting::create(['key'=>$k,'value'=>$v]);

        // ── Hero Section ─────────────────────────────────────────────
        HeroSection::create([
            'badge_text'          => '🚀 Now Powering 10,000+ Businesses',
            'headline'            => 'Intelligent AI Solutions',
            'headline_highlight'  => 'For Tomorrow\'s World',
            'subheadline'         => 'Harness the power of artificial intelligence to automate processes, gain insights, and scale your business like never before.',
            'cta_primary_text'    => 'Start Free Trial',
            'cta_primary_url'     => '/contact',
            'cta_secondary_text'  => 'Watch Demo',
            'cta_secondary_url'   => '#demo',
            'is_active'           => true,
        ]);

        // ── Services ─────────────────────────────────────────────────
        $services = [
            ['title'=>'Machine Learning','short_description'=>'Build predictive models that learn from your data and improve over time, driving better business decisions.','icon'=>'fa-solid fa-brain','color'=>'#6366f1','sort_order'=>1,'is_featured'=>true],
            ['title'=>'Natural Language Processing','short_description'=>'Process and understand human language — chatbots, sentiment analysis, document extraction.','icon'=>'fa-solid fa-comments','color'=>'#8b5cf6','sort_order'=>2,'is_featured'=>true],
            ['title'=>'Computer Vision','short_description'=>'Enable machines to interpret visual data — image recognition, object detection, defect analysis.','icon'=>'fa-solid fa-eye','color'=>'#06b6d4','sort_order'=>3,'is_featured'=>true],
            ['title'=>'AI Automation','short_description'=>'Automate repetitive workflows with intelligent bots, RPA, and end-to-end process automation.','icon'=>'fa-solid fa-robot','color'=>'#10b981','sort_order'=>4],
            ['title'=>'Data Analytics','short_description'=>'Transform raw data into actionable insights with AI-powered dashboards and reporting.','icon'=>'fa-solid fa-chart-line','color'=>'#f59e0b','sort_order'=>5],
            ['title'=>'AI Consulting','short_description'=>'Expert guidance to define your AI strategy, roadmap, and implementation plan.','icon'=>'fa-solid fa-lightbulb','color'=>'#ef4444','sort_order'=>6],
        ];
        foreach ($services as $s) {
            Service::create(array_merge($s, ['slug' => \Illuminate\Support\Str::slug($s['title']), 'is_active'=>true]));
        }

        // ── Blog Categories ───────────────────────────────────────────
        $categories = [
            ['name'=>'Machine Learning',      'color'=>'#6366f1'],
            ['name'=>'Natural Language Processing','color'=>'#8b5cf6'],
            ['name'=>'Computer Vision',        'color'=>'#06b6d4'],
            ['name'=>'Industry News',          'color'=>'#10b981'],
            ['name'=>'Tutorials',              'color'=>'#f59e0b'],
        ];
        $cats = [];
        foreach ($categories as $c) {
            $cats[] = BlogCategory::create(array_merge($c, ['slug'=>\Illuminate\Support\Str::slug($c['name']),'is_active'=>true]));
        }

        // ── Tags ──────────────────────────────────────────────────────
        $tagNames = ['AI','Deep Learning','Python','TensorFlow','PyTorch','GPT','LLM','Neural Networks','Data Science','Automation'];
        $tags = [];
        foreach ($tagNames as $t) $tags[] = Tag::create(['name'=>$t,'slug'=>\Illuminate\Support\Str::slug($t)]);

        // ── Blog Posts ────────────────────────────────────────────────
        $posts = [
            [
                'title'       => 'Getting Started with Large Language Models in 2025',
                'excerpt'     => 'A comprehensive guide to understanding and deploying large language models for your business applications.',
                'content'     => '<p>Large Language Models (LLMs) have revolutionized how we interact with AI systems...</p><p>In this guide, we will walk through the fundamentals of LLMs, how they work, and how you can leverage them in your applications.</p><h2>What are LLMs?</h2><p>Large Language Models are neural networks trained on massive datasets of text...</p>',
                'category_id' => $cats[0]->id,
                'is_featured' => true,
                'status'      => 'published',
            ],
            [
                'title'       => 'Building Production-Ready NLP Pipelines',
                'excerpt'     => 'Learn how to design scalable NLP pipelines for text classification, entity extraction, and sentiment analysis.',
                'content'     => '<p>Natural Language Processing pipelines are the backbone of modern AI applications...</p>',
                'category_id' => $cats[1]->id,
                'is_featured' => true,
                'status'      => 'published',
            ],
            [
                'title'       => 'Computer Vision with PyTorch: A Practical Guide',
                'excerpt'     => 'Hands-on tutorial building a real-time object detection system using PyTorch and YOLO.',
                'content'     => '<p>Computer vision enables machines to understand and interpret visual information...</p>',
                'category_id' => $cats[2]->id,
                'is_featured' => false,
                'status'      => 'published',
            ],
        ];
        foreach ($posts as $p) {
            $post = BlogPost::create([
                'blog_category_id' => $p['category_id'],
                'user_id'     => 1,
                'title'       => $p['title'],
                'slug'        => \Illuminate\Support\Str::slug($p['title']),
                'excerpt'     => $p['excerpt'],
                'content'     => $p['content'],
                'is_featured' => $p['is_featured'],
                'status'      => $p['status'],
                'published_at'=> now(),
            ]);
            $post->tags()->attach(array_slice(array_column($tags,'id'), 0, 3));
        }

        // ── Team Members ──────────────────────────────────────────────
        $team = [
            ['name'=>'Dr. Sarah Chen',     'role'=>'Chief AI Officer',    'bio'=>'PhD in Machine Learning from MIT. 15 years experience in AI research.',  'sort_order'=>1],
            ['name'=>'Marcus Rodriguez',   'role'=>'Head of Engineering',  'bio'=>'Former Google AI engineer with expertise in distributed systems.',      'sort_order'=>2],
            ['name'=>'Priya Patel',        'role'=>'Lead Data Scientist',  'bio'=>'Specializes in NLP and computer vision with 10+ published papers.',      'sort_order'=>3],
            ['name'=>'James Wilson',       'role'=>'AI Solutions Architect','bio'=>'Designs enterprise-scale AI infrastructure for Fortune 500 companies.', 'sort_order'=>4],
        ];
        foreach ($team as $m) TeamMember::create(array_merge($m, ['is_active'=>true]));

        // ── Testimonials ──────────────────────────────────────────────
        $testimonials = [
            ['name'=>'Emily Watson',  'company'=>'TechCorp Inc.',   'role'=>'CTO',     'content'=>'AI Nexus transformed our data processing pipeline. We went from 2-day reports to real-time insights. Exceptional team!',         'rating'=>5,'sort_order'=>1],
            ['name'=>'Robert Kim',    'company'=>'StartupXYZ',      'role'=>'CEO',     'content'=>'The NLP solution they built for us handles 1M+ customer queries daily with 97% accuracy. Incredible work.',                       'rating'=>5,'sort_order'=>2],
            ['name'=>'Lisa Thompson', 'company'=>'RetailPro',       'role'=>'Director','content'=>'Their computer vision system reduced our quality control defects by 84%. ROI was achieved within 3 months.',                     'rating'=>5,'sort_order'=>3],
        ];
        foreach ($testimonials as $t) Testimonial::create(array_merge($t, ['is_active'=>true]));

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info('🔑 Admin login: admin@ainexus.com / password');
    }
}
