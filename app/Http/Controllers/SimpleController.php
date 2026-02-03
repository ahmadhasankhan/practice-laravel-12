<?php

namespace App\Http\Controllers;

use App\Services\SimpleLogger;
use Illuminate\Http\Request;


class SimpleController extends Controller
{
    public function __construct(public SimpleLogger $simpleLogger)
    {
        //$simpleLogger = new SimpleLogger();
    }

    public function index(){
       $message = $this->simpleLogger->log("User accessed the test page");
       dd($message);
    }
}
