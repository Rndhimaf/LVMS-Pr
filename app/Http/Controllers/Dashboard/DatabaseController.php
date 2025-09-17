<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DatabaseController extends Controller
{
    /**
     * Menampilkan halaman database.
     */
    public function index()
    {

        return Inertia::render('dashboard/Database');
    }
}
