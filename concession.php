<?php


require_once __DIR__ . '/Vehicule.php';
require_once __DIR__ . '/voiture.php';
require_once __DIR__ . '/Camion.php';
require_once __DIR__ . '/velo.php';

class Concession
{
    public function test(): void
    {
        $vehicule = new Vehicule("Peugeot", "208", 2019, 4, 980);
        $voiture  = new Voiture ("Renault", "Clio", 2020, 4, 950);
        $camion   = new Camion  ("Mercedes", "Actros", 2018, 6, 8000);
        $velo     = new Velo    ("Decathlon", "VTT Rockrider", 2021, 2, 14);
        $voiture->setPrice(950);
        $camion->setPrice(42000);
        echo "Prix voiture: {$voiture->getPrice()} | Prix camion: {$camion->getPrice()}<br>";

        /*echo "<h3>Test</h3>";
        echo "Vehicule: {$vehicule->model}<br>";
        echo "Voiture: {$voiture->model}<br>";
        echo "Camion: {$camion->model}<br>";
        echo "Velo: {$velo->model}<br>";*/
    }
}


/*$app = new Concession();
$app->test();*/
