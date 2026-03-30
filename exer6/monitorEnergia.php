<?php
class MonitorEnergia {
    private $leituraAnterior;
    private $leituraAtual;
    private $bandeira;

    public function __construct($anterior, $atual, $bandeira) {
        $this->leituraAnterior = $anterior;
        $this->leituraAtual = $atual;
        $this->bandeira = $bandeira;
    }

    public function calcularConsumo() {
        return $this->leituraAtual - $this->leituraAnterior;
    }

    public function definirTarifa() {
        switch ($this->bandeira) {
            case "Verde": return 0.50;
            case "Amarela": return 0.65;
            case "Vermelha": return 0.80;
            default: return 0;
        }
    }

    public function calcularValorTotal() {
        return $this->calcularConsumo() * $this->definirTarifa();
    }

    public function exibirFatura() {
        return "Consumo: " . $this->calcularConsumo() . " KWh <br>
                Bandeira: $this->bandeira <br>
                Total: R$ " . $this->calcularValorTotal();
    }
}
?>