<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $features = [
            [
                'title' => 'High Quality Photos',
                'desc' => 'We use professional cameras for best results'
            ],
            [
                'title' => 'Fun Props',
                'desc' => 'Lots of props to make your photos fun'
            ],
            [
                'title' => 'Instant Printing',
                'desc' => 'Get your photos instantly'
            ]
        ];

        return view('index', compact('features'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $packages = [
            [
                'name' => 'Basic Package',
                'price' => '$100',
                'features' => ['2 Hours', 'Unlimited Photos', 'Basic Props']
            ],
            [
                'name' => 'Premium Package',
                'price' => '$200',
                'features' => ['4 Hours', 'Unlimited Photos', 'Premium Props']
            ]
        ];

        return view('services', compact('packages'));
    }

    public function contact()
    {
        return view('contact');
    }
}