<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

class ImageUploadController extends Controller
{    use ImageUploadTrait;

    public function index(){
        $images = Image::orderBy("created_at","desc")->paginate(10);
        return view("images", compact("images"));
    }
    public function create()
    {
        return view('upload');
    } 
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
            $path = $this->uploadImage($request->file('image'), 'posts');
            Image::create(["path"=>$path]);

            return back()->with('image', $path);
    }
}
