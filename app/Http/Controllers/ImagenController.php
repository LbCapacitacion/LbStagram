<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

use Intervention\Image\Laravel\Facades\Image;

class ImagenController extends Controller
{
    

    public function store(Request $request){
        
        $imagen = $request->file('file');
        $nombreimagen = Str::uuid() . "." . $imagen->extension();
        $imagenServidor = Image::read($imagen->getPathname());

        $imagenServidor->cover(1000, 1000);

        $imagenPath = public_path('uploads') . '/' . $nombreimagen;

        $imagenServidor->save($imagenPath);
        return response()->json(['imagen' => $nombreimagen]);
    }
}
