<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\View\View;

class DemoCustomerController extends Controller
{
    public function home(): View
    {
        $movies = DemoData::movies();

        return view('home', [
            'featuredMovie' => $movies[3], // Dune: Part Two looks epic as default Hero!
            'allMovies' => $movies,
            'nowShowing' => array_values(array_filter($movies, fn ($m) => $m['status'] === 'now_showing')),
            'comingSoon' => array_values(array_filter($movies, fn ($m) => $m['status'] === 'coming_soon')),
            'cinemas' => DemoData::cinemas(),
            'promotions' => DemoData::promotions(),
            'showtimes' => DemoData::showtimes(),
        ]);
    }

    public function movies(): View
    {
        return view('movies.index', [
            'movies' => DemoData::movies(),
        ]);
    }

    public function movieDetail(string $slug): View
    {
        return view('movies.show', [
            'movie' => DemoData::findMovie($slug),
            'cinemas' => DemoData::cinemas(),
            'showtimes' => DemoData::showtimes(),
            'reviews' => DemoData::reviews(),
            'castMembers' => DemoData::castMembers(),
        ]);
    }

    public function booking(int $showtimeId = 1001): View
    {
        return view('bookings.create', [
            'showtime' => DemoData::findShowtime($showtimeId),
            'seatMap' => DemoData::seatMap(),
            'combos' => DemoData::combos(),
            'promotions' => DemoData::promotions(),
        ]);
    }

    public function myBookings(): View
    {
        return view('bookings.index', [
            'bookings' => DemoData::bookings(),
        ]);
    }

    public function profile(): View
    {
        return view('profile.index');
    }

    public function login(): View
    {
        return view('auth.login');
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }
}
