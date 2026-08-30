@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')

    <div class="col-md-10 offset-md-1 dashboard-title-container">
        <h1>Meus Empregos</h1>
    </div>

    <div class="col-md-10 offset-md-1 dashboard-empregos-container">
        @if(count($empregos ?? []) > 0)
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Localização</th>
                    <th scope="col">Ações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($empregos as $emprego)
                    <tr>
                        <td scope="row">{{ $loop->index + 1 }}</td>
                        <td><a href="/empregos/{{ $emprego->id }}">{{ $emprego->nome }}</a></td>
                        <td>{{ $emprego->localizacao }}</td> <!-- Show location of the job -->
                        <td>
                            <a href="/empregos/{{ $emprego->id }}/edit" class="btn btn-info edit-btn">
                                <ion-icon name="create-outline"></ion-icon> Editar
                            </a>
                            <form action="/empregos/{{ $emprego->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger delete-btn">
                                    <ion-icon name="trash-outline"></ion-icon> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p>Não possui empregos registados! <a href="/empregos/criar">Criar Emprego</a></p>
        @endif
    </div>

@endsection
