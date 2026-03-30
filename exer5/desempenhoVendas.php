<?php
class DesempenhoVendas {
    private $nome;
    private $salarioBase;
    private $vendas;

    public function __construct($nome, $salarioBase, $vendas) {
        $this->nome = $nome;
        $this->salarioBase = $salarioBase;
        $this->vendas = $vendas;
    }

    public function calcularComissao() {
        return $this->vendas * 0.05;
    }

    public function verificarMeta($meta) {
        return ($this->vendas > $meta) ? 500 : 0;
    }

    public function getSalarioFinal($meta) {
        return $this->salarioBase + $this->calcularComissao() + $this->verificarMeta($meta);
    }

    public function exibirContraCheque($meta) {
        return "Nome: $this->nome <br>
                Vendas: R$ $this->vendas <br>
                Comissão: R$ " . $this->calcularComissao() . " <br>
                Bônus: R$ " . $this->verificarMeta($meta) . " <br>
                Salário Final: R$ " . $this->getSalarioFinal($meta);
    }
}
?>