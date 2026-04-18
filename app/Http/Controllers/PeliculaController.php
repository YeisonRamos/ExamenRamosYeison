<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index()
    {
        $peliculas = Pelicula::all();
        return view('admin.peliculas.index', compact('peliculas'));
    }

    public function create()
    {
        return view('admin.peliculas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'genero' => 'required|max:255',
            'duracion' => 'required|max:50',
            'imagenPortada' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        $pelicula = new Pelicula();
        $pelicula->nombre = $request->nombre;
        $pelicula->genero = $request->genero;
        $pelicula->duracion = $request->duracion;

        if ($request->hasFile('imagenPortada')) {
            $imagen = $request->file('imagenPortada');
            $nombreArchivo = time() . '_' . $imagen->getClientOriginalName();
            $rutaDestino = public_path('uploads/portadas');
            $imagen->move($rutaDestino, $nombreArchivo);
            $pelicula->imagenPortada = 'uploads/portadas/' . $nombreArchivo;
        }

        $pelicula->save();

        return redirect()->route('admin.peliculas.index')
            ->with('mensaje', 'La película se registró correctamente.')
            ->with('icono', 'success');
    }

    public function edit($id)
    {
        $pelicula = Pelicula::find($id);
        return view('admin.peliculas.edit', compact('pelicula'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'genero' => 'required|max:255',
            'duracion' => 'required|max:50',
            'imagenPortada' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        $pelicula = Pelicula::find($id);
        $pelicula->nombre = $request->nombre;
        $pelicula->genero = $request->genero;
        $pelicula->duracion = $request->duracion;

        if ($request->hasFile('imagenPortada')) {
            if ($pelicula->imagenPortada && file_exists(public_path($pelicula->imagenPortada))) {
                unlink(public_path($pelicula->imagenPortada));
            }

            $imagen = $request->file('imagenPortada');
            $nombreArchivo = time() . '_' . $imagen->getClientOriginalName();
            $rutaDestino = public_path('uploads/portadas');
            $imagen->move($rutaDestino, $nombreArchivo);
            $pelicula->imagenPortada = 'uploads/portadas/' . $nombreArchivo;
        }

        $pelicula->save();

        return redirect()->route('admin.peliculas.index')
            ->with('mensaje', 'La película se actualizó correctamente.')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $pelicula = Pelicula::find($id);

        if ($pelicula->imagenPortada && file_exists(public_path($pelicula->imagenPortada))) {
            unlink(public_path($pelicula->imagenPortada));
        }

        $pelicula->delete();

        return redirect()->route('admin.peliculas.index')
            ->with('mensaje', 'La película se eliminó correctamente.')
            ->with('icono', 'success');
    }
}