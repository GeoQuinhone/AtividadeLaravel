@extends('app')

@section('title', 'Detalhes da Tarefa')

@section('content')
<h1>Detalhes da Tarefa</h1>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">{{ $tarefa->titulo }}</h4>
    <p class="card-text"><strong>Descrição:</strong> {{ $tarefa->descricao }}</p>
    <p><strong>Concluída:</strong> {{ $tarefa->concluida ? 'Sim' : 'Não' }}</p>
    <p><strong>Categoria:</strong> {{ $tarefa->categoria->nome ?? 'Sem categoria' }}</p>

    <a class="btn btn-primary" href="{{ route('tarefas.edit', $tarefa) }}">Editar</a>
    <a class="btn btn-secondary" href="{{ route('tarefas.index') }}">Voltar</a>
  </div>
</div>
@endsection
