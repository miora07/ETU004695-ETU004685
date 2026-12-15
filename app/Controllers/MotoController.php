<?php

namespace app\Controllers;

require_once __DIR__ . '/../Models/Moto.php';

use app\Models\Moto;
use Flight;

class MotoController
{
    public function ajouter(): void
    {
        $model = new Moto();

       
        $versementMinimum = Flight::request()->data->versementMinimum;
        $dateDebut = Flight::request()->data->date_debut;

        $model->setVersementMinimum(

            $versementMinimum,
            $dateDebut
        );

        Flight::redirect('/');
    }
    public function voirVersement(){
        $model = new Moto();
        $idMoto = Flight::request()->data->moto;
        $dateDebut = Flight::request()->data->date_debut;
        $versement = $model->getVersementJour($idMoto,$dateDebut);
        
  Flight::render('moto/versementJour', ['versementJour' => $versement]);
    }

    public function updatePourcentage(){
        $model = new Moto();
        $dateDebut = Flight::request()->data->date_debut;
        $versementMinimum=Flight::request()->data->versementMinimum;
        $reduit = Flight::request()->data->reduit;
        $normal = Flight::request()->data->normal;
        $model->modifierPourcentage($dateDebut,$versementMinimum,$reduit , $normal);
         Flight::redirect('/');
    }
}