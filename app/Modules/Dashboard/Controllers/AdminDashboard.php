<?php
namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class AdminDashboard extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard');
    }
}