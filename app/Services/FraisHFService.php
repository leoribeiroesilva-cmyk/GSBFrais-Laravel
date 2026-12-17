<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\FraisHF;
use Illuminate\Database\QueryException;

class FraisHFService
{
    public function getListFraisHF($id)
    {
        try {
            $liste = FraisHF::query()
                ->select('fraishorsforfait.*')
                ->where('id_frais', '=', $id)
                ->orderBy('date_fraishorsforfait', 'desc')
                ->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getTotalHF($id)
    {
        try {
            $total = FraisHF::query()
                ->where('id_frais', '=', $id)
                ->sum('montant_fraishorsforfait');
            return $total;
        } catch (QueryException $exception) {
            $userMessage = "Erreur lors de l'addition à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFraisHF(FraisHF $fraisHF)
    {
        try {
            $fraisHF->save();
        } catch (QueryException $exception) {
            if ($fraisHF->id_fraishorsforfait) {
                $userMessage = "Erreur de la modification de la base de données ";
            } else {
                $userMessage = "Erreur de l'ajout à la base de données";
            }
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
    public function getFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            return $fraisHF;
        } catch (QueryException $exception) {
            $userMessage = "Erreur de récupération à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
    public function deleteFraisHF($idHF){
        try{
            $fraisHF = FraisHF::query()->find($idHF);
            $fraisHF->delete();
        } catch (QueryException $exception) {
            $userMessage = "Erreur de suppréssion à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
