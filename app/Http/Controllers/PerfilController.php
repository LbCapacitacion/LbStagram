<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        // dd('aqui se muestra el formulario');
        return view('perfil.index');
    }
    public function store(Request $request)
    {
        // dd('guardando cambios');
        //modificar el request
        $request->request->add(['username' => Str::slug($request->username)]);
        $this->validate($request, [
            'username' => ['required', 'unique:users,username,' . auth()->user()->id, 'min:3', 'max:20', 'not_in:twitter,editar-perfil'],
        ]);

        if ($request->imagen) {
            $imagen = $request->file('imagen');
            $nombreimagen = Str::uuid() . "." . $imagen->extension();
            $imagenServidor = Image::read($imagen->getPathname());

            $imagenServidor->cover(1000, 1000);

            $imagenPath = public_path('perfiles') . '/' . $nombreimagen;

            $imagenServidor->save($imagenPath);
        }

        //guardar cambios

        $usuario = User::find(auth()->user()->id);

        $usuario->username = $request->username;

        $usuario->imagen = $nombreimagen ?? auth()->user()->imagen ?? '';

        $usuario->save();

        return redirect()->route('post.index', $usuario->username);

        
    }
}
