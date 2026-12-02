@extends('plantilla.app')

@section('contenido')
    <x-crud-pagina recurso="usuarios" titulo="Usuarios" singular="usuario" crear="Nuevo usuario"
        :modo="$modo" :entidad="$entidad" :registros="$registros ?? null" :texto="$texto ?? ''"
        :campos="[
            'name' => ['etiqueta' => 'Nombre', 'max' => 255],
            'email' => ['etiqueta' => 'Correo electrónico', 'tipo' => 'email', 'max' => 255],
            'password' => ['etiqueta' => 'Contraseña', 'tipo' => 'password', 'min' => 8, 'max' => 72],
            'activo' => ['etiqueta' => 'Estado', 'tipo' => 'checkbox', 'etiquetaOpcion' => 'Activo', 'predeterminado' => true, 'mostrar' => 'estado'],
        ]" />
@endsection
