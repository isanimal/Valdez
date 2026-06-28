<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isSeller(), 403);

        return view('seller.index', [
            'assetsUrl' => config('services.seller_assets.url', 'http://localhost:8081'),
        ]);
    }

    public function assets(Request $request)
    {
        abort_unless($request->user()->isSeller(), 403);

        return view('seller.assets', [
            'assetsUrl' => config('services.seller_assets.url', 'http://localhost:8081'),
        ]);
    }
}
