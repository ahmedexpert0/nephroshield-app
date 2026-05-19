<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;

class AdminDashboardController
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'title' => 'Admin Dashboard',
        ]);
    }
}
