@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier client</h1>

    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $client->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $client->email }}">
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="{{ $client->telephone }}">
        </div>
        <div class="mb-3">
            <label>Entreprise</label>
            <select name="entreprise_id" class="form-select" required>
                <option value="">-- Choisir une entreprise --</option>
                @foreach($entreprises as $entreprise)
                    <option value="{{ $entreprise->id }}" @selected($entreprise->id == $client->entreprise_id)>{{ $entreprise->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
