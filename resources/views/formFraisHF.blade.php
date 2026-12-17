@extends('layouts.master')

@section('content')
    <form method="post" action="{{ url('/validerFraisHF') }}">
        {{ csrf_field() }}

        <h1>@if($fraisHF->id_fraishorsforfait)
                Modification
            @else
                Ajout
            @endif d'une fiche de frais hors forfait
        </h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group ">
                <label class="col-md-3 hidden-label">Identifiant :</label>
                <div class="col-md-6">
                    <input type="hidden" name="id" value="{{ $id }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 hidden-label">IdentifiantHF :</label>
                <div class="col-md-6">
                    <input type="hidden" name="idHF" value="{{ $fraisHF->id_fraishorsforfait }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Date : </label>
                <div class="col-md-6">
                    <input type="text" name="date" value="{{ $fraisHF->date_fraishorsforfait }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Libelle : </label>
                <div class="col-md-6">
                    <input type="text" name="libelle" value="{{ $fraisHF->lib_fraishorsforfait }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant :</label>
                <div class="col-md-6">
                    <input type="number" name="montant" value="{{ $fraisHF->montant_fraishorsforfait }}">
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/listerFraisHF/'.$id) }}';">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
    @if(isset($erreur))
        <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
    @endif
@endsection
