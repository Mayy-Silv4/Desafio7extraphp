<?php
class SistemaLogin {
    private $usuario;
    private $senha;
    private $tentativas = 0;

    public function __construct($usuario, $senha) {
        $this->usuario = $usuario;
        $this->senha = $senha;
    }

    public function validarSenha($senhaInformada) {
        if ($this->senha === $senhaInformada) {
            return true;
        } else {
            $this->tentativas++;
            return false;
        }
    }

    public function verificarBloqueio() {
        if ($this->tentativas >= 3) {
            return "Conta Bloqueada";
        }
        return "";
    }

    public function exibirStatus($usuarioInformado, $senhaInformada) {
        if ($usuarioInformado !== $this->usuario) {
            return "Usuário Não Encontrado";
        }

        if ($this->verificarBloqueio()) {
            return $this->verificarBloqueio();
        }

        if ($this->validarSenha($senhaInformada)) {
            return "Acesso Autorizado";
        }

        return "Senha Incorreta";
    }
}
?>