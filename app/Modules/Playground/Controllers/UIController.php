<?php
namespace App\Modules\Playground\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class UIController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Playground/UI');
    }
}