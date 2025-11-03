<?php

namespace App\Http\Controllers;

use App\Models\Wine;
use Illuminate\Http\Request;

class WineController extends Controller
{
    public function index()
    {
        return Wine::with('packs')->get();
    }

    public function show($id)
    {
        return Wine::with('packs')->findOrFail($id);
    }
}
