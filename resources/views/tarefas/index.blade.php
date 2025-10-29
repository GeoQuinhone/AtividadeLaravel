@extends('app')

@section('title', 'Lista de Tarefas')

@section('content')
<h1>Lista de Tarefas</h1>

<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Descrição</th>
      <th>Concluída</th>
      <th>Categoria</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach($tarefas as $tarefa)
      <tr>
        <td>{{ $tarefa->id }}</td>
        <td>
          <a href="{{ route('tarefas.show', $tarefa) }}">{{ $tarefa->titulo }}</a>
        </td>
        <td>{{ Str::limit($tarefa->descricao, 40) }}</td>
        <td>{{ $tarefa->concluida ? 'Sim' : 'Não' }}</td>
        <td>{{ $tarefa->categoria->nome ?? 'Sem categoria' }}</td>
        <td>
          <a class="btn btn-primary btn-sm" href="{{ route('tarefas.edit', $tarefa) }}">Editar</a>

          <form action="{{ route('tarefas.destroy', $tarefa) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" type="submit">Excluir</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<a class="btn btn-success" href="{{ route('tarefas.create') }}">Nova Tarefa</a>
@endsection
