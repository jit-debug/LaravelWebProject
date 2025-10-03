<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Jether G. Caminero',

            'title' => 'Full Stack Developer',

            'email' => 'jethercamineroo@gmail.com',

            'phone' => '+639156534373',

            'location' => 'PH, Manila Malabon',

            'bio' => '2nd year BSIT student, adn learning web developer with 1 years of experience in python ',

           'profile_image' => '/images/OIP.webp',

            'skills' => 'Laravel, PHP, JavaScript, HTML5, CSS3',

           'projects' => [

     

        'title' => 'Your Project Name',

        'description' => 'Description of what this project does',

        'image' => '/images/project1.jpg',  

        'technologies' => 'Laravel', 'Vue.js', 'MySQL',

        'demo_url' => 'https://your-project-demo.com',

        'github_url' => 'https://github.com/yourusername/project'

   

    // Add more projects...

],
    

        
            'experience' =>  " ", // Experience data

            'education' => " ", // Education data

            'social_links' =>  " " // Social media links

        ];      


        return view('portfolio.index', compact('portfolio'));

    }

}