<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
class ImageGenerator
{
    public function __construct(private AiService $aiService)
    {

    }
   public function generate(string $prompt): string
   {
       return $this->aiService->generateImage($prompt);
   }
}
