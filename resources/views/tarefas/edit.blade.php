@extends('app')

@section('title', 'Editar Tarefa')

@section('content')
<h1>Editar Tarefa</h1>

<form action="{{ route('tarefas.update', $tarefa) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" name="titulo" id="titulo" class="form-control" value="{{ old('titulo', $tarefa->titulo) }}" required>
  </div>

  <div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea name="descricao" id="descricao" rows="4" class="form-control" required>{{ old('descricao', $tarefa->descricao) }}</textarea>
  </div>

  <div class="mb-3">
    <label for="concluida" class="form-label">Concluída?</label>
    <select name="concluida" id="concluida" class="form-select">
      <option value="0" {{ !$tarefa->concluida ? 'selected' : '' }}>Não</option>
      <option value="1" {{ $tarefa->concluida ? 'selected' : '' }}>Sim</option>
    </select>
  </div>

  <div class="mb-3">
    <label for="categoria_id" class="form-label">Categoria</label>
    <select name="categoria_id" id="categoria_id" class="form-select">
      @foreach($categorias as $categoria)
        <option value="{{ $categoria->id }}" {{ $tarefa->categoria_id == $categoria->id ? 'selected' : '' }}>
          {{ $categoria->nome }}
        </option>
      @endforeach
    </select>
  </div>

  <button type="submit" class="btn btn-success">Salvar Alterações</button>
  <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
