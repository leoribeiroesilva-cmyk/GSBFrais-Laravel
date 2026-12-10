@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>liste des frais hors forfait</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th>Montant</th>
            <th class="text-center">Modifié</th>
            <th class="text-center">Supprimé</th>
        </tr>
        </thead>
        @foreach($fraisHF as $fraiHF)
            <tr>
                <td>{{$fraiHF->date_fraishorsforfait}}</td>
                <td>{{$fraiHF->lib_fraishorsforfait}}</td>
                <td>{{$fraiHF->montant_fraishorsforfait}}</td>
                <td><a href="{{url('/editerFraisHF/'.$fraiHF->id_fraishorsforfait)}}" class="btn btn-primary ">Modifier</a></td>
                <td><a href="{{url('/supprimerFraisHF/'.$fraiHF->id_fraishorsforfait)}}" class="btn btn-danger " id="suppr"
                    onclick="return confirm ('Supprimer cette frais hors forfait')">
                        Supprimé
                    </a></td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" class="text-end">Montant total</td>
            <td>{{ $totalHF }}</td>
        </tr>
    </table>
    <a class="btn btn-primary" href="{{ url('/ajouterFraisHF/'.$frais->id_frais) }}">Ajouté un frais hors forfait</a>
@endsection
