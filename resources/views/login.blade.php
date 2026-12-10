@extends('layout')
@section('titre', 'Connexion')
@section('contenu')
<form method="post" action="{{ route('login.store') }}">@csrf
<label for="email">Adresse e-mail</label><input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}">
<label for="password">Mot de passe</label><input id="password" name="password" type="password" required autocomplete="current-password">
<p><button>Se connecter</button></p></form>
@endsection
