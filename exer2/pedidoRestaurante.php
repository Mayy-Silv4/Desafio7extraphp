<?php
class PedidoRestaurante {
    private $consumo;
    private $couvert = 0;
    private $pessoas;

    public function __construct($consumo, $pessoas) {
        $this->consumo = $consumo;
        $this->pessoas = $pessoas;
    }

    public function adicionarCouvert($valor) {
        $this->couvert += $valor;
    }

    public function calcularTaxaServico() {
        return $this->consumo * 0.10;
    }

    public function totalComTaxas() {
        return $this->consumo + $this->calcularTaxaServico() + $this->couvert;
    }

    public function dividirConta() {
        return $this->totalComTaxas() / $this->pessoas;
    }

    public function exibirConta() {
        return "Consumo: R$ $this->consumo <br>
                Taxa: R$ " . $this->calcularTaxaServico() . " <br>
                Couvert: R$ $this->couvert <br>
                Total: R$ " . $this->totalComTaxas() . " <br>
                Por pessoa: R$ " . $this->dividirConta();
    }
}
?>