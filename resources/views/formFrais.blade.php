@extends('layouts.master')

@section('content')
    <form method="post" action="{{ url('/validerFrais') }}">
        {{ csrf_field() }}

        <h1>Ajout d'une fiche de frais</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="from-group">
                <label class="col-md-3">Mois: </label>
                <div class="col-md-6">
                    <input type="text" name="anneemois" value="" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant saisi</label>
                <div class="col-md-6">
                    <input type="text" name="Montantsaisi" value="" class="form-control" disabled>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Nb justificatifs</label>
                <div class="col-md-6">
                    <input type="text" name="Nbjustificatifs" value="" class="form-control" required>
                </div>
            </div>
        </div>
    </form>
@endsection
