<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $tag = new Tag();
        $tag->title = 'Привет мир!';
        $tag->save();
        return view('admin.index');
    }
}
