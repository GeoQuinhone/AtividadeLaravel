@extends('app')

@section('title', 'Lista de Categorias')

@section('content')
<h1>Lista de Categorias</h1>

<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categorias as $categoria)
      <tr>
        <td>{{ $categoria->id }}</td>
        <td>
          <a href="{{ route('categorias.show', $categoria->id) }}">
            {{ $categoria->nome }}
          </a>
        </td>
        <td>
          <a class="btn btn-primary btn-sm" href="{{ route('categorias.edit', $categoria->id) }}">
            Editar
          </a>

          <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
              Excluir
            </button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<a class="btn btn-success" href="{{ route('categorias.create') }}">Nova Categoria</a>
@endsection
