<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\View\View;

class DemoAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => DemoData::revenueStats(),
        ]);
    }

    public function movies(): View
    {
        return view('admin.movies.index', [
            'movies' => DemoData::movies(),
        ]);
    }

    public function cinemas(): View
    {
        return view('admin.cinemas.index', [
            'cinemas' => DemoData::cinemas(),
            'seatMap' => DemoData::seatMap(),
        ]);
    }

    public function showtimes(): View
    {
        return view('admin.showtimes.index', [
            'showtimes' => DemoData::showtimes(),
            'movies' => DemoData::movies(),
            'cinemas' => DemoData::cinemas(),
        ]);
    }

    public function combos(): View
    {
        return view('admin.combos.index', [
            'combos' => DemoData::combos(),
        ]);
    }

    public function promotions(): View
    {
        return view('admin.promotions.index', [
            'promotions' => DemoData::promotions(),
        ]);
    }

    public function bookings(): View
    {
        return view('admin.bookings.index', [
            'bookings' => DemoData::bookings(),
            'refunds' => DemoData::refundRequests(),
        ]);
    }
}
