<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminFrontController extends Controller
{
    function dashboardSection()
    {
        return view('admin.dashboard.dashboard-section');
    }

    function productSection()
    {
        return view('admin.dashboard.product-section');
    }

    function categorySection()
    {
        return view('admin.dashboard.category-section');
    }

    function brandSection()
    {
        return view('admin.dashboard.brand-section');
    }
}