<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisHFService;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FraisHFController extends Controller
{
    public function listFraisHF($id){
        try {
            $service = new FraisService();
            $frais = $service->getFrais($id);
            $service = new FraisHFService();
            $fraisHF = $service->getListFraisHF($id);
            $totalHF = $service->getTotalHF($id);
            return view('listFraisHF',compact('frais','fraisHF','id', 'totalHF'));
        } catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }
    public function addFraisHF($id)
    {
        try {
            $fraisHF = new FraisHF();
            $fraisHF->date_fraishorsforfait = date("Y-m-d");

            return view('formFraisHF',compact('id', 'fraisHF'));
        } catch (Exception $exception){
            return view('error', compact('exception'));
        }

    }
    public function validFraisHF(Request $request)
    {
        try {
            $idHF = $request->input('idHF');
            $id = $request->input('id');

            if ($idHF){
                $serviceHF = new FraisHFService();
                $fraisHF = $serviceHF->getFraisHF($idHF);
            } else {
                $fraisHF = new FraisHF();
                $fraisHF->id_frais = $id;
            }

            $fraisHF->date_fraishorsforfait = $request->input('date');
            $fraisHF->montant_fraishorsforfait = $request->input('montant');
            $fraisHF->lib_fraishorsforfait = $request->input('libelle');

            $serviceHF = new FraisHFService();
            $serviceHF->saveFraisHF($fraisHF);

            return redirect('listerFraisHF/'.$fraisHF->id_frais);
        } catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }
    public function editFraisHF($idHF)
    {
        try {
            $serviceHF = new FraisHFService();
            $fraisHF = $serviceHF->getFraisHF($idHF);
            $erreur = Session::get('erreur');
            $id = $fraisHF->id_frais;
            return view('formFraisHF', compact('erreur','id', 'idHF', 'fraisHF'));
        } catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }
    public function removeFraisHF($idHF)
    {
        try {
            $serviceHF = new FraisHFService();
            $fraisHF = $serviceHF->getFraisHF($idHF);
            $id = $fraisHF->id_frais;

            $serviceHF->deleteFraisHF($idHF);
            return redirect('/listerFraisHF/'.$id);
        } catch (Exception $exception){
                return view('error', compact('exception'));
        }
    }
}
