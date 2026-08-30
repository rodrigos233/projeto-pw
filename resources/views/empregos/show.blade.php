<!-- resources/views/empregos/show.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Detalhes do Emprego</h1>

        <h3>{{ $emprego->titulo }}</h3>
        <p><strong>Localização:</strong> {{ $emprego->localizacao }}</p>
        <p><strong>Setor:</strong> {{ $emprego->setor }}</p>
        <p><strong>Habilitações:</strong> {{ $emprego->habilitacoes }}</p>
        <p><strong>Descrição:</strong> {{ $emprego->descricao }}</p>
        <p><strong>Recrutador:</strong> {{ $emprego->user->name ?? 'Desconhecido' }}</p>
        <p><strong>Criado em:</strong> {{ $emprego->created_at->format('d/m/Y') }}</p>

        <!-- Only show Edit and Delete buttons if the logged-in user is the recruiter -->
        @if(auth()->user()->id === $emprego->user_id)
            <a href="{{ route('empregos.edit', $emprego->id) }}" class="btn btn-primary">Editar</a>

            <form action="{{ route('empregos.destroy', $emprego->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Excluir</button>
            </form>
        @endif

        <!-- Check if the user has already applied -->
        @if ($emprego->applications()->where('user_id', auth()->id())->exists())
            <p>Você já se inscreveu para este emprego.</p>
            <!-- Display the cover letter if the user has applied -->
            @php
                $application = $emprego->applications()->where('user_id', auth()->id())->first();
            @endphp
            @if($application && $application->cover_letter)
                <p><strong>Candidatura:</strong> {{ $application->cover_letter }}</p>
            @endif
        @else
            <!-- Application Form -->
            <form action="{{ route('empregos.apply', $emprego->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="cover_letter" class="form-label">Candidatura:</label>
                    <textarea class="form-control" id="cover_letter" name="cover_letter" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Aplicar</button>
            </form>
        @endif

        <a href="{{ route('empregos.index') }}" class="btn btn-secondary mt-3">Voltar</a>
    </div>
@endsection
