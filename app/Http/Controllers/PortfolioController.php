<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio home page.
     */
    public function index(): View
    {
        $portfolio = config('portfolio');

        return view('portfolio.index', [
            'portfolio' => $portfolio,
            'projects' => $portfolio['projects'],
        ]);
    }
}
