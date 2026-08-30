<!-- resources/views/empregos/index.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-center mb-4">Lista de Empregos</h1>

        <!-- Search Form -->
        <form method="GET" action="{{ route('empregos.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Buscar">
                <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
        </form>

        <!-- Grid for Cards -->
        <div class="row">
            @foreach ($empregos as $emprego)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body">
                            <h5 class="card-title">{{ $emprego->titulo }}</h5>
                            <p class="card-text">{{ Str::limit($emprego->descricao, 100, '...') }}</p>
                            <a href="{{ route('empregos.show', $emprego->id) }}" class="btn btn-info btn-sm">Ver Detalhes</a>

                            <!-- Check if the user has already applied -->
                            @if ($emprego->applications()->where('user_id', auth()->id())->exists())
                                <p class="mt-2 text-success">You have already applied for this job.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $empregos->links() }}
        </div>
    </div>
@endsection
