@extends('layout')
@section('titre', 'Ajouter une demande')
@section('contenu')
<form method="post" action="{{ route('demandes.store') }}">@csrf
<label for="nom">Nom du client</label><input id="nom" name="nom_client" required maxlength="255" value="{{ old('nom_client') }}">
<label for="date">Date de la demande</label><input id="date" name="date_demande" type="date" required max="{{ today()->toDateString() }}" value="{{ old('date_demande', today()->toDateString()) }}">
<p><button>Enregistrer</button></p></form><a href="{{ route('demandes.index') }}">Retour aux demandes</a>
@endsection
