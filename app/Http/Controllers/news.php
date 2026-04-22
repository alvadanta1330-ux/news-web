<?php

namespace App\Http\Controllers;
use App\Models\news_model;

use Carbon\Traits\Timestamp;
use Illuminate\Http\Request;

class news extends Controller
{
    //
    public function index(){
        
        $news = news_model::all();
        return view("welcome",compact("news"));
    }


}
