<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
class BlogPostGenerator
{
   public function generate(string $prompt): string
   {
       $aiService = new AiService();

       return $aiService->generateText($prompt);
   }
}
