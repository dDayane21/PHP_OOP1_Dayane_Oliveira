<?php


class Company {
    public $name;
    public $location;
    public $tot_employees = 0;
    public static $avg_salary = 1500;
    public static $total = 0;

    public function __construct($nome, $sede, $dipendenti = 0){
        $this->name = $nome;
        $this->location = $sede;
        $this->tot_employees = $dipendenti;
    }

    public function checkIfGreater($int1, $int2){
        if($int1 > $int2){
            return true;
        }
        return false;
    }

    public function printCheckEmployees($num = 0){
        if($this->checkIfGreater($this->tot_employees, $num)){
            echo "L'ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti. \n";
        }else{
            echo "L'ufficio $this->name con sede in $this->location non ha dipendenti. \n";
        }
    }

    public function calculateAnnualCost($int = 12){
        return $this->tot_employees * (self::$avg_salary * $int);
    }

    public function printCalculatedAnnualCost($month = 12){
        echo "-----$this->name-----\n";
        echo "Il costo annuale dell'Azienda $this->name è di " .$this->calculateAnnualCost($month) . " euro \n";
    }

    public function calculateProgressiveCost($month =12){
        return self::$total += $this->calculateAnnualCost($month);
    }
    public static function printCalculatedFinalTotal(){
        echo "La holding ha una previsione di spesa pari a: " . self::$total . " euro \n";
    }

}
 
$company1 = new Company('Barilla', 'Italia', 50);
$company1->printCheckEmployees();
$company1->calculateProgressiveCost();

$company2 = new Company('Tesla', 'USA', 25);
$company2->printCheckEmployees();
$company2->calculateProgressiveCost();

$company3 = new Company('Deli', 'India', 0);
$company3->printCheckEmployees();
$company3->calculateProgressiveCost();

$company4 = new Company('Toyota', 'Giappone', 12);
$company4->printCheckEmployees();
$company4->calculateProgressiveCost();

$company5 = new Company('Aulab', 'Italia', 5);
$company5->printCheckEmployees();
$company5->calculateProgressiveCost();

Company::printCalculatedFinalTotal();