<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        // Get active languages ordered by sort_order and name
        $languages = Language::getActive();

        return response()->json([
            'success' => true,
            'data' => $languages,
        ]);
    }
}

