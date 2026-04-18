@extends('adminlte::page')

@section('content_header')
    <h1><b>LISTADO DE PELICULAS</b></h1>
    <hr>
@stop

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-danger">
                <div class="card-header bg-danger">
                    <h3 class="card-title">Películas Registradas En El Sistema</h3>

                    <div class="card-tools">
                        <a href="{{ url('/admin/peliculas/create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nueva Película
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead style="background-color: #f8d7da;">
                            <tr>
                                <th style="text-align: center">Nro</th>
                                <th style="text-align: center">Portada</th>
                                <th style="text-align: center">Nombre</th>
                                <th style="text-align: center">Género</th>
                                <th style="text-align: center">Duración</th>
                                <th style="text-align: center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $contador = 1;
                            @endphp

                            @foreach ($peliculas as $pelicula)
                                <tr>
                                    <td style="text-align: center; vertical-align: middle;">
                                        {{ $contador++ }}
                                    </td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        <div style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                            @if($pelicula->imagenPortada)
                                                <img src="{{ asset($pelicula->imagenPortada) }}"
                                                    alt="portada"
                                                    width="70"
                                                    height="90"
                                                    style="object-fit: cover; border-radius: 8px; border: 1px solid #ccc;">
                                            @else
                                                <span class="badge badge-secondary">Sin imagen</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="vertical-align: middle;">{{ $pelicula->nombre }}</td>
                                    <td style="vertical-align: middle;">{{ $pelicula->genero }}</td>
                                    <td style="vertical-align: middle;">{{ $pelicula->duracion }}</td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        <a href="{{ url('/admin/peliculas/'.$pelicula->id.'/edit') }}"
                                        class="btn btn-success btn-sm"
                                        title="Editar"
                                        style="margin-right: 8px;">
                                            <i class="fas fa-pencil-alt"></i>Editar
                                        </a>

                                        <form action="{{ url('/admin/peliculas/'.$pelicula->id) }}"
                                            method="POST"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('¿Desea eliminar este registro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>

                                        <script>
                                            function preguntar{{ $pelicula->id }}(event) {
                                                event.preventDefault();

                                                Swal.fire({
                                                    title: '¿Desea eliminar este registro?',
                                                    text: 'Esta acción no se podrá deshacer.',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Eliminar',
                                                    confirmButtonColor: '#dc3545',
                                                    denyButtonColor: '#6c757d',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        document.getElementById('miFormulario{{ $pelicula->id }}').submit();
                                                    }
                                                });
                                            }
                                        </script>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

@stop

@section('css')
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stop