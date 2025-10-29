@extends('app')

@section('title', 'Nova Categoria')

@section('content')
<h1>Criar Categoria</h1>

<form action="{{ route('categorias.store') }}" method="POST">
  @csrf

  <div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" class="form-control" id="nome" name="nome" required>
  </div>

  <button type="submit" class="btn btn-success">Salvar</button>
  <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection
