@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des Frais</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Montant Saisi</th>
            <th>Nbjustificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th>Modifier</th>
        </tr>
        </thead>
        @foreach($fiches as $fiche)
            <tr>
                <td>{{$fiche->anneemois}}</td>
                <td></td>
                <td>{{$fiche->nbjustificatifs}}</td>
                <td>{{$fiche->montantvalide}}</td>
                <td>{{$fiche->id_etat}}</td>
                <td></td>
            </tr>
        @endforeach
    </table>
@endsection
