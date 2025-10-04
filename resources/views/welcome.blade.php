@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h1 class="display-4">Bienvenue sur notre systeme de gestion des clients et des entreprises</h1>
    <p class="lead">Gérez facilement vos entreprises et vos clients avec cette application.</p>
</div>

<div class="row">
    <!-- Carte Entreprises -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Entreprises</h5>
                <p class="card-text">Consultez, ajoutez et modifiez vos entreprises.</p>
                <a href="{{ route('entreprises.index') }}" class="btn btn-primary">Voir les entreprises</a>
            </div>
        </div>
    </div>

    <!-- Carte Clients -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Clients</h5>
                <p class="card-text">Gérez la liste de vos clients associés aux entreprises.</p>
                <a href="{{ route('clients.index') }}" class="btn btn-success">Voir les clients</a>
            </div>
        </div>
    </div>
</div>
@endsection
