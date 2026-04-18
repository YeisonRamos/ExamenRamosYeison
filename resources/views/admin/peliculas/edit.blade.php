@extends('adminlte::page')

@section('content_header')
    <h1><b>Editar pelicula</b></h1>
    <hr>
@stop

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-danger">
                <div class="card-header bg-danger">
                    <h3 class="card-title">Llene los datos del formulario</h3>
                </div>

                <div class="card-body">
                    <form action="{{ url('/admin/peliculas/'.$pelicula->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- IMAGEN --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Imagen Portada</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control" name="imagenPortada" id="imagenPortada" accept="image/*" onchange="mostrarImagen(event)">
                                    </div>

                                    <div class="text-center">
                                        @if($pelicula->imagenPortada)
                                            <img id="preview-imagen"
                                                 src="{{ asset($pelicula->imagenPortada) }}"
                                                 alt="portada"
                                                 width="220"
                                                 height="260"
                                                 style="object-fit:cover; border:1px solid #ccc; border-radius:8px;">
                                        @else
                                            <img id="preview-imagen"
                                                 src=""
                                                 alt=""
                                                 width="220"
                                                 height="260"
                                                 style="display:none; object-fit:cover; border:1px solid #ccc; border-radius:8px;">
                                        @endif
                                    </div>

                                    @error('imagenPortada')
                                        <small style="color:red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- DATOS --}}
                            <div class="col-md-8">
                                <div class="row">
                                    {{-- NOMBRE --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Nombre</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-film"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre"
                                                       value="{{ old('nombre', $pelicula->nombre) }}"
                                                       placeholder="Escriba el nombre de la pelicula" required>
                                            </div>
                                            @error('nombre')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- GENERO --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Genero</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-list"></i></span>
                                                </div>
                                                <select name="genero" class="form-control" required>
                                                    <option value="">Seleccione un genero</option>
                                                    <option value="Accion" {{ old('genero', $pelicula->genero) == 'Accion' ? 'selected' : '' }}>Accion</option>
                                                    <option value="Comedia" {{ old('genero', $pelicula->genero) == 'Comedia' ? 'selected' : '' }}>Comedia</option>
                                                    <option value="Drama" {{ old('genero', $pelicula->genero) == 'Drama' ? 'selected' : '' }}>Drama</option>
                                                    <option value="Terror" {{ old('genero', $pelicula->genero) == 'Terror' ? 'selected' : '' }}>Terror</option>
                                                    <option value="Romance" {{ old('genero', $pelicula->genero) == 'Romance' ? 'selected' : '' }}>Romance</option>
                                                    <option value="Ciencia Ficcion" {{ old('genero', $pelicula->genero) == 'Ciencia Ficcion' ? 'selected' : '' }}>Ciencia Ficcion</option>
                                                    <option value="Animacion" {{ old('genero', $pelicula->genero) == 'Animacion' ? 'selected' : '' }}>Animacion</option>
                                                </select>
                                            </div>
                                            @error('genero')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- DURACION --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Duracion</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="duracion"
                                                       value="{{ old('duracion', $pelicula->duracion) }}"
                                                       placeholder="Ej: 120 min" required>
                                            </div>
                                            @error('duracion')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ url('/admin/peliculas') }}" class="btn btn-default">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>

                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Actualizar
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@stop

@section('js')
<script>
    function mostrarImagen(event) {
        let archivo = event.target.files[0];
        let preview = document.getElementById('preview-imagen');

        if (archivo) {
            let reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(archivo);
        }
    }
</script>
@stop