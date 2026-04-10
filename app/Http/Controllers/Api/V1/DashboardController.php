<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Enquiry, Post, Service, Testimonial};

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'posts'           => Post::count(),
            'published_posts' => Post::where('status', 'published')->count(),
            'enquiries'       => Enquiry::count(),
            'unread_enquiries'=> Enquiry::where('is_read', false)->count(),
            'services'        => Service::count(),
            'testimonials'    => Testimonial::count(),
            'recent_enquiries'=> Enquiry::latest()->limit(5)->get(),
        ]);
    }
}
