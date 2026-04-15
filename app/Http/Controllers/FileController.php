<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\Support\Facades\Storage;


class FileController extends Controller
{
    function index(){
       return view('file');


    }

    function list(){
        return File::orderBy('id','desc')->get();
    }

    function store(Request $request){
        $request->validate([
            'title'=>'required',
            'file'=>'required|file'
        ]);
         $path = $request->file('file')->store('posts','public');

          $file = File::create([
            'title' => $request->title,
            'file'  => $path
        ]);

         return response()->json(['status' => 'success']);
    }

     public function delete($id)
    {
        $file = File::find($id);

        Storage::disk('public')->delete($file->file);

        $file->delete();

        return response()->json(['status' => 'deleted']);
    }

     public function download($id)
    {
        $file = File::find($id);

        return Storage::disk('public')->download($file->file);
    }
}
    
