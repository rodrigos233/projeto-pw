@extends('layouts.app') <!-- Use the correct layout with the blue header -->
@section('title', 'Bem-vindo')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <!-- Welcome Message -->
            <div class="col-md-8">
                <div class="card shadow-sm rounded">
                    <div class="card-body text-center">
                        <h1 class="card-title mb-4">Bem-vindo ao Portal de Empregos</h1>
                        <p class="card-text">Encontre as melhores oportunidades de trabalho na nossa plataforma.</p>
                        @guest
                            <p class="text-muted">Por favor, faça login para acessar mais funcionalidades.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <!-- Highlights Section -->
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="card shadow-sm rounded">
                    <div class="card-body">
                        <h2 class="card-title mb-3">Destaques</h2>
                        <p class="card-text">Explore os empregos mais recentes e populares.</p>
                        <a href="{{ route('empregos.index') }}" class="btn btn-info">Ver Empregos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
