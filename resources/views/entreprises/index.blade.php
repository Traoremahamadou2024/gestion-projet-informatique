@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des entreprises</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('entreprises.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entreprises as $entreprise)
                <tr>
                    <td>{{ $entreprise->nom }}</td>
                    <td>{{ $entreprise->email }}</td>
                    <td>{{ $entreprise->telephone }}</td>
                    <td>
                        <a href="{{ route('entreprises.edit', $entreprise) }}" class="btn btn-warning btn-sm">Modifier</a>

                        <form action="{{ route('entreprises.destroy', $entreprise) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $entreprises->links() }}
</div>
@endsection
