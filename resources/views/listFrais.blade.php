@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des fiches de frais</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Titre</th>
            <th>Modification</th>
            <th>Montant saisi</th>
            <th>Nb Justificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th></th>
        </tr>
        </thead>
        @foreach($fiches as $fiche)
            <tr>
                <td>{{$fiche->anneemois}}</td>
                <td>{{$fiche->titre}}</td>
                <td>{{$fiche->datemodification}}</td>
                <td>{{$fiche->totalHF}}</td>
                <td>{{$fiche->nbjustificatifs}}</td>
                <td>{{$fiche->montantvalide}}</td>
                <td>{{$fiche->lib_etat}}</td>
                <td><a href="{{ url('/editerFrais/'.$fiche->id_frais) }}">Modifier</a> </td>
            </tr>
        @endforeach
    </table>
@endsection
