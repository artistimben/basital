<?php

namespace App\Http\Controllers;

use App\Models\BuilderPart;

class BuilderController extends Controller
{
    public function index()
    {
        $builderParts = BuilderPart::with('categories')->orderBy('sort_order')->get();

        return view('builder', [
            'builderParts' => $builderParts,
        ]);
    }
}
