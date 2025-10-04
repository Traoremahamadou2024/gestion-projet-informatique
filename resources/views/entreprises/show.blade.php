@extends('layout')

@section('content')
<h2>Détails de l’Entreprise</h2>
<div class="card mb-3">
    <div class="card-body">
        <h4>{{ $entreprise->nom }}</h4>
        <p>Email : {{ $entreprise->email }}</p>
        <p>Téléphone : {{ $entreprise->telephone }}</p>
    </div>
</div>

<h4>Clients de cette entreprise</h4>
@if($clients->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
        @foreach($clients as $client)
            <tr>
                <td>{{ $client->nom }}</td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->telephone }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $clients->links('pagination::bootstrap-5') }}
@else
    <p>Aucun client trouvé pour cette entreprise.</p>
@endif

<a href="{{ route('entreprises.index') }}" class="btn btn-secondary mt-3">Retour</a>
@endsection

@foreach($entreprises as $entreprise)
<tr>
    <td>{{ $entreprise->nom }}</td>
    <td>{{ $entreprise->email }}</td>
    <td>
        <a href="{{ route('entreprises.edit', $entreprise) }}" class="btn btn-warning btn-sm">Modifier</a>
        <form action="{{ route('entreprises.destroy', $entreprise) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Supprimer</button>
        </form>
    </td>
</tr>
@endforeach
    