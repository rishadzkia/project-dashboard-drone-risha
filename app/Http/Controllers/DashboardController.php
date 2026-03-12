<?php

namespace App\Http\Controllers;

use Kreait\Firebase\Contract\Database;

class DashboardController extends Controller
{
    public function index(Database $database)
    {
        $sensor = $database->getReference('sensor')->getValue();

        return view('dashboard', compact('sensor'));
    }
}
