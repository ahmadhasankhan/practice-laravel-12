<?php

namespace App\Services;

use GuzzleHttp\Client;

class AiService
{
    public function generateText(string $prompt): string{

        // $client Make http call to AI
        return "Generated text for " . $prompt;
    }

    public function generateImage(string $prompt): string{
        // $client Make http call to AI
        return "Generated image for " . $prompt;
    }
}