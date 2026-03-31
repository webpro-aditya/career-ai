<?php

namespace App\Http\Controllers\Ui;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Cache the home page content for 60 minutes to improve performance
        $homeContent = Cache::remember('home_page_content', 60, function () {
            return view('pages.home')->render();
        });

        return response($homeContent);
    }
}
