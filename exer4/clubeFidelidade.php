<?php
class ClubeFidelidade {
    private $cliente;
    private $pontos;
    private $valorCompra;

    public function __construct($cliente, $pontos, $valorCompra) {
        $this->cliente = $cliente;
        $this->pontos = $pontos;
        $this->valorCompra = $valorCompra;
    }

    public function converterParaPontos() {
        $novos = floor($this->valorCompra / 10);
        $this->pontos += $novos;
    }

    public function verificarResgate($custoBrinde) {
        return ($this->pontos >= $custoBrinde) ? "Resgate Autorizado" : "Pontos Insuficientes";
    }

    public function aplicarResgate($custoBrinde) {
        if ($this->pontos >= $custoBrinde) {
            $this->pontos -= $custoBrinde;
        }
    }

    public function extrato() {
        $valor = $this->pontos * 0.5;
        return "Cliente: $this->cliente <br>
                Pontos: $this->pontos <br>
                Equivalente: R$ $valor";
    }
}
?>