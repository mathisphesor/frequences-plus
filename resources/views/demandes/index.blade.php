@extends('layout')
@section('titre', 'Demandes d’intervention')
@section('contenu')
<p><a href="{{ route('demandes.create') }}">Ajouter une demande</a></p>
@if($demandes->isEmpty())<p>Aucune demande.</p>
@else
<table><thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Prestations</th></tr></thead><tbody>
@foreach($demandes as $demande)
<tr><td>{{ $demande->id }}</td><td>{{ $demande->nom_client }}</td><td>{{ $demande->date_demande->format('d/m/Y') }}</td><td><a href="{{ route('demandes.show', $demande) }}">Voir le détail</a></td></tr>
@endforeach
</tbody></table>@endif
@endsection
