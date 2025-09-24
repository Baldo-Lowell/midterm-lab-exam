<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Coffee Shop',

            'title' => 'Your Daily Brew Your Daily Grind',

            'email' => 'john.doe@example.com',

            'phone' => '+639074562134',

            'location' => 'PH, Manila',

            'bio' => ' Serving the community since 1995',

            'profile_image' => 'https://img.pikbest.com/origin/10/04/46/886pIkbEsTGN8.png!bw700',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}