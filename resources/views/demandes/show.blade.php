@extends('layout')
@section('titre', 'Demande n° '.$demande->id)
@section('contenu')
<p>{{ $demande->nom_client }} · {{ $demande->date_demande->format('d/m/Y') }}</p>
@forelse($demande->prestations as $prestation)
<h2>{{ $prestation->libelle }}</h2>
<p>{{ number_format($prestation->prix, 2, ',', ' ') }} €</p><ul>
@forelse($prestation->competences as $competence)
<li>{{ $competence->code }} · {{ $competence->libelle }}</li>
@empty<li>Aucune compétence renseignée.</li>@endforelse
</ul>
@empty<p>Aucune prestation enregistrée.</p>@endforelse
<p><a href="{{ route('demandes.index') }}">Retour aux demandes</a></p>
<form method="post" action="{{ route('demandes.destroy', $demande) }}" onsubmit="return confirm('Supprimer cette demande et toutes ses prestations ?')">
@csrf @method('DELETE')
<button>Supprimer la demande</button>
</form>
@endsection
