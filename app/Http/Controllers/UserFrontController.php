<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Inertia;

class UserFrontController extends Controller
{
    function homeSection()
    {
        return Inertia::render('HomeSection');
    }

    function loginSection()
    {
        return Inertia::render('Auth/LoginSection');
    }

    function verifyOtpSection()
    {
        return Inertia::render('Auth/VerifySection');
    }

    function profileSection()
    {
        return Inertia::render('ProfileSection');
    }

    function wishListSection()
    {
        return Inertia::render('WishListSection');
    }
    function cartListSection()
    {
        return Inertia::render('CartListSection');
    }

    function productOverviewsSection()
    {
        return Inertia::render('DetailsSection');
    }
    function policySection()
    {
        return Inertia::render('PolicySection');
    }
    function productByBrandSection()
    {
        return Inertia::render('ProductByBrandSection');
    }
    function productByCategorySection()
    {
        return Inertia::render('ProductByCategorySection');
    }

}