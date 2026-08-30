@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>Adicionar Emprego</h1>

        <form action="{{ route('empregos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" name="titulo" id="titulo" required>
            </div>

            <div class="mb-3">
                <label for="localizacao" class="form-label">Localização</label>
                <input type="text" class="form-control" name="localizacao" id="localizacao" required>
            </div>

            <div class="mb-3">
                <label for="setor" class="form-label">Setor</label>
                <input type="text" class="form-control" name="setor" id="setor" required>
            </div>

            <div class="mb-3">
                <label for="habilitacoes" class="form-label">Habilitações</label>
                <input type="text" class="form-control" name="habilitacoes" id="habilitacoes" required>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">Adicionar</button>
        </form>
    </div>
@endsection
