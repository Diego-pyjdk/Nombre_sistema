<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class Usuariocontroller extends Catalogocontroller
{
    protected string $recurso = 'usuarios';

    protected string $vista = 'usuario.index';

    protected string $nombre = 'Usuario';

    public function index(Request $request): View
    {
        $texto = $this->texto($request);
        $registros = User::where('name', 'like', '%'.$texto.'%')
            ->orWhere('email', 'like', '%'.$texto.'%')
            ->orderByDesc('id')
            ->paginate(5)
            ->appends(['texto' => $texto]);

        return $this->pagina('index', null, compact('registros', 'texto'));
    }

    public function create(): View
    {
        return $this->pagina('crear');
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        User::create($this->datosUsuario($request));

        return $this->confirmar('creado');
    }

    public function show(User $usuario): View
    {
        return $this->pagina('mostrar', $usuario);
    }

    public function edit(User $usuario): View
    {
        return $this->pagina('editar', $usuario);
    }

    public function update(UsuarioRequest $request, User $usuario): RedirectResponse
    {
        $usuario->fill($this->datosUsuario($request));
        if ($usuario->isDirty('email')) {
            $usuario->email_verified_at = null;
        }
        $usuario->save();

        return $this->confirmar('actualizado');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        return $this->eliminar($usuario);
    }

    private function datosUsuario(UsuarioRequest $request): array
    {
        $datos = $request->validated();
        if (isset($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
        } else {
            unset($datos['password']);
        }

        return $datos;
    }
}
