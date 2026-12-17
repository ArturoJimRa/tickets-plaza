@extends('layouts.app')

@section('title', 'Editar Ticket')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">✏️ Editar ticket {{ $ticket->folio ?? '#'.$ticket->id }}</h5>
            </div>

            <div class="card-body">

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-secondary small">
                    Estado actual: <strong>{{ $ticket->estado }}</strong>.
                    Puedes editar el ticket mientras no esté cerrado. El área destino no se puede cambiar;
                    si te equivocaste de área, cierra este ticket y crea uno nuevo.
                </div>

                <form method="POST" action="{{ route('tickets.update', $ticket->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text"
                               name="titulo"
                               class="form-control"
                               maxlength="255"
                               value="{{ old('titulo', $ticket->titulo) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="5"
                                  required>{{ old('descripcion', $ticket->descripcion) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="categoria_id" id="categoria" class="form-select" required>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('categoria_id', $ticket->categoria_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="contenedor-subcategoria"
                         style="{{ $subcategorias->isEmpty() ? 'display: none;' : '' }}">
                        <label class="form-label">Subcategoría</label>
                        <select name="subcategoria_id" id="subcategoria" class="form-select">
                            <option value="">Seleccione una subcategoría</option>
                            @foreach($subcategorias as $sub)
                                <option value="{{ $sub->id }}"
                                    {{ old('subcategoria_id', $ticket->subcategoria_id) == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const categoriaSelect = document.getElementById('categoria');
    const subcategoriaSelect = document.getElementById('subcategoria');
    const contenedor = document.getElementById('contenedor-subcategoria');

    categoriaSelect.addEventListener('change', function () {

        const categoriaId = this.value;
        subcategoriaSelect.innerHTML = '<option value="">Cargando...</option>';

        fetch(`/subcategorias/${categoriaId}`)
            .then(response => {
                if (!response.ok) throw new Error('Error en servidor');
                return response.json();
            })
            .then(data => {
                subcategoriaSelect.innerHTML = '<option value="">Seleccione una subcategoría</option>';

                if (data.length === 0) {
                    contenedor.style.display = 'none';
                    return;
                }

                contenedor.style.display = 'block';
                data.forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id;
                    opt.textContent = sub.nombre;
                    subcategoriaSelect.appendChild(opt);
                });
            })
            .catch(() => {
                contenedor.style.display = 'none';
                subcategoriaSelect.innerHTML = '<option value="">Seleccione una subcategoría</option>';
            });
    });

});
</script>

@endsection
