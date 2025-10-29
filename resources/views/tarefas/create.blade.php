@extends('app')

@section('title', 'Nova Tarefa')

@section('content')
<h1>Criar Nova Tarefa</h1>

<form action="{{ route('tarefas.store') }}" method="POST">
  @csrf

  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" class="form-control" id="titulo" name="titulo" required>
  </div>

  <div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea class="form-control" id="descricao" name="descricao"></textarea>
  </div>

  <div class="mb-3">
    <label for="categoria_id" class="form-label">Categoria</label>
    <select class="form-select" id="categoria_id" name="categoria_id" required>
      <option value="">Selecione uma categoria</option>
      @foreach($categorias as $categoria)
        <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label for="concluida" class="form-label">Concluída?</label>
    <select class="form-select" id="concluida" name="concluida" required>
      <option value="0">Não</option>
      <option value="1">Sim</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Salvar</button>
  <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection
