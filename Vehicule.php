<?php
class Vehicule{
    public $brand;
    public $model;
    public $color;
    public $year_of_making;
    public $poids;
    public $matricule;
    public $vitesse;
    private $price = 0.0;
    public $state;
    public $nb_roues;

    function __construct($brand, $model, $year_of_making, $nb_roues, $poids){
        $this->brand = $brand;
        $this->model = $model;
        $this->year_of_making = $year_of_making;
        $this->poids = $poids;
        $this->nb_roues = $nb_roues;
        $this->vitesse = 0;
        $this->state = "Disponible";
        $this->color = $this->color ?? "—";
        $this->matricule = $this->matricule ?? "—";
    }
    public function getPrice(): float { return $this->price; }
    public function setPrice(float $price){ $this->price = $price; }

    // Helper: returns the child class name (Voiture, Camion, Velo, etc.)
    public function getType(): string { return (new \ReflectionClass($this))->getShortName(); }
}
