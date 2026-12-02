@props(['campos', 'entidad' => null, 'editar' => false])

@foreach ($campos as $nombre => $campo)
    @php
        $tipo = $campo['tipo'] ?? 'text';
        $fijo = $campo['fijo'] ?? false;
        $valor = '';
        if ($tipo !== 'password') {
            $valor = $entidad?->getAttribute($nombre) ?? ($campo['predeterminado'] ?? null);
            if ($errors->crud->any() && !($editar && $fijo)) {
                $valor = old($nombre, $valor);
            }
            $valor = is_scalar($valor) ? (string) $valor : '';
        }
        $id = 'crud-'.$nombre;
        $invalido = $errors->crud->has($nombre);
    @endphp

    <div class="{{ $campo['ancho'] ?? 'col-12 col-md-6' }}">
        @unless ($tipo === 'checkbox')
            <label class="form-label" for="{{ $id }}">{{ $campo['etiqueta'] }}</label>
        @endunless

        @if ($tipo === 'checkbox')
            <div class="form-check form-switch">
                <input type="hidden" name="{{ $nombre }}" value="0">
                <input id="{{ $id }}" name="{{ $nombre }}" type="checkbox" role="switch" value="1"
                    @class(['form-check-input', 'is-invalid' => $invalido]) data-crud-campo @checked($valor === '1')
                    @if ($invalido) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
                <label class="form-check-label" for="{{ $id }}">{{ $campo['etiquetaOpcion'] ?? $campo['etiqueta'] }}</label>
            </div>
        @elseif ($tipo === 'select')
            <select id="{{ $id }}" name="{{ $nombre }}" @class(['form-select', 'is-invalid' => $invalido])
                data-crud-campo required @if ($invalido) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
                <option value="">Seleccione una opción</option>
                @foreach ($campo['opciones'] as $codigo => $etiqueta)
                    <option value="{{ $codigo }}" @selected((string) $codigo === $valor)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        @elseif ($tipo === 'password')
            <input id="{{ $id }}" name="{{ $nombre }}" type="password" autocomplete="new-password"
                @class(['form-control', 'is-invalid' => $invalido]) data-crud-campo data-crud-requerido-al-crear
                @required(!$editar) minlength="{{ $campo['min'] }}" maxlength="{{ $campo['max'] }}"
                aria-describedby="{{ $id }}-ayuda{{ $invalido ? ' '.$id.'-error' : '' }}"
                @if ($invalido) aria-invalid="true" @endif>
            <div class="form-text" id="{{ $id }}-ayuda">Al editar, deja este campo vacío para conservar la contraseña actual.</div>
        @elseif ($tipo === 'textarea')
            <textarea id="{{ $id }}" name="{{ $nombre }}" @class(['form-control', 'is-invalid' => $invalido])
                data-crud-campo rows="2" maxlength="{{ $campo['max'] }}" required
                @if ($invalido) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>{{ $valor }}</textarea>
        @else
            <input id="{{ $id }}" name="{{ $nombre }}" type="{{ $tipo }}" value="{{ $valor }}"
                @class(['form-control', 'is-invalid' => $invalido]) data-crud-campo required
                @if ($fijo) data-crud-fijo @readonly($editar) @endif
                @if (isset($campo['max'])) {{ $tipo === 'number' ? 'max' : 'maxlength' }}="{{ $campo['max'] }}" @endif
                @if (isset($campo['min'])) min="{{ $campo['min'] }}" @endif
                @if (isset($campo['paso'])) step="{{ $campo['paso'] }}" @endif
                @if ($invalido) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
        @endif

        @error($nombre, 'crud')
            <div @class(['invalid-feedback', 'd-block' => $tipo === 'checkbox']) id="{{ $id }}-error">{{ $message }}</div>
        @enderror
    </div>
@endforeach
