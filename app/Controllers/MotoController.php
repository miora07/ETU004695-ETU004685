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

        $idMoto = Flight::request()->data->moto;
        $versementMinimum = Flight::request()->data->versementMinimum;
        $dateDebut = Flight::request()->data->date_debut;

        $model->setVersementMinimum(
            $idMoto,
            $versementMinimum,
            $dateDebut
        );

        Flight::redirect('/');
    }
}