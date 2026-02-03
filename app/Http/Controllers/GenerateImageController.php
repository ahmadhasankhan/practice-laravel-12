<?php

namespace App\Http\Controllers;

use App\Services\AiService;
use App\Services\ImageGenerator;
use Laravel\Mcp\Request;

class GenerateImageController extends Controller
{
    public function __invoke(Request $request, ImageGenerator $imageGenerator)
    {
        return view('generate', [
            'image' => $imageGenerator->generate("A beautiful sunset")
        ]);
    }

//    public function test()
//    {
//        return view('generate', ['image' => $this->imageGenerator->generate("A beautiful sunset")]);
//    }
}