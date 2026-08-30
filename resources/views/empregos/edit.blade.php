@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Emprego</h2>

        <form action="{{ route('empregos.update', $emprego->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="titulo">Title</label>
                <input type="text" name="titulo" value="{{ old('titulo', $emprego->titulo) }}" required class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Description</label>
                <textarea name="descricao" required class="form-control">{{ old('descricao', $emprego->descricao) }}</textarea>
            </div>

            <div class="form-group">
                <label for="localizacao">Location</label>
                <input type="text" name="localizacao" value="{{ old('localizacao', $emprego->localizacao) }}" required class="form-control">
            </div>

            <div class="form-group">
                <label for="setor">Sector</label>
                <input type="text" name="setor" value="{{ old('setor', $emprego->setor) }}" required class="form-control">
            </div>

            <div class="form-group">
                <label for="habilitacoes">Qualifications</label>
                <input type="text" name="habilitacoes" value="{{ old('habilitacoes', $emprego->habilitacoes) }}" required class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
