<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PageController extends Controller
{
    public function login(): InertiaResponse
    {
        return Inertia::render('Auth/LoginPage');
    }

    public function products(): InertiaResponse
    {
        return Inertia::render('Products/IndexPage');
    }

    public function productCreate(): InertiaResponse
    {
        return Inertia::render('Products/FormPage', ['productId' => null]);
    }

    public function productEdit(int $product): InertiaResponse
    {
        return Inertia::render('Products/FormPage', ['productId' => $product]);
    }

    public function categories(): InertiaResponse
    {
        return Inertia::render('Categories/IndexPage');
    }

    public function categoryCreate(): InertiaResponse
    {
        return Inertia::render('Categories/FormPage', ['categoryId' => null]);
    }

    public function categoryEdit(int $category): InertiaResponse
    {
        return Inertia::render('Categories/FormPage', ['categoryId' => $category]);
    }
}
