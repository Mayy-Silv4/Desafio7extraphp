<?php
class LocadoraVeiculo {
    private $modelo;
    private $valorDiaria;
    private $kmInicial;
    private $kmFinal;

    public function __construct($modelo, $valorDiaria, $kmInicial, $kmFinal) {
        $this->modelo = $modelo;
        $this->valorDiaria = $valorDiaria;
        $this->kmInicial = $kmInicial;
        $this->kmFinal = $kmFinal;
    }

    public function calcularDias($quantidade) {
        return $quantidade * $this->valorDiaria;
    }

    public function calcularKmRodado() {
        return $this->kmFinal - $this->kmInicial;
    }

    public function calcularCustoExtra($limiteGratis, $valorPorKm) {
        $km = $this->calcularKmRodado();
        if ($km > $limiteGratis) {
            return ($km - $limiteGratis) * $valorPorKm;
        }
        return 0;
    }

    public function gerarFatura($dias, $limite, $valorKm) {
        $base = $this->calcularDias($dias);
        $extra = $this->calcularCustoExtra($limite, $valorKm);
        $total = $base + $extra;

        return "Modelo: $this->modelo <br>
                Dias: $dias <br>
                KM Rodados: " . $this->calcularKmRodado() . " <br>
                Total: R$ $total";
    }
}
?>