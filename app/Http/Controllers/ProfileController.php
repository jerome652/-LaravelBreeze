<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => '',

            'title' => 'GLOBAL RECIPROCAL COLLEGES',

            'email' => 'john.doe@example.com',

            'phone' => '+639074562134',

            'location' => 'PH, Manila',

            'bio' => 'TOUCHING HEARTS, RENEWING MINDS, TRANSFORMING LIVES',

            'profile_image' => 'https://static.vecteezy.com/system/resources/previews/009/030/733/non_2x/grc-logo-grc-letter-grc-letter-logo-design-initials-grc-logo-linked-with-circle-and-uppercase-monogram-logo-grc-typography-for-technology-business-and-real-estate-brand-vector.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            // 'projects' => [...], // Project data

            // 'experience' => [...], // Experience data

            // 'education' => [...], // Education data

            // 'social_links' => [...] // Social media links

        ];  

        return view('portfolio.index', compact('portfolio'));

    }

}