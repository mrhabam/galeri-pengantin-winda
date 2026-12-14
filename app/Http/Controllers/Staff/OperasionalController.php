<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;

class OperasionalController extends Controller
{
    public function index()
    {
        return view('staff.jadwal');
    }
}