<?php

class Usuario {
    // Atributos agora são PRIVATE para garantir o encapsulamento
    private $id_usuario;
    private $nome_usuario;
    private $sobrenome_usuario;
    private $email_usuario;
    private $senha_usuario;
    private $data_nascimento_usuario;
    private $data_contratacao_usuario;
    private $ativo_usuario;
    private $adm_usuario;
    private $matricula_usuario;
    private $cpf_usuario;
    private $telefone_usuario;
    private $codigo_voto_usuario;
    private $data_codigo_expiracao;
    private $ultimo_acesso_usuario;

    public function __construct(
        $nome_usuario = null,
        $sobrenome_usuario = null,
        $email_usuario = null,
        $senha_usuario = null,
        $data_contratacao_usuario = null,
        $data_nascimento_usuario = null,
        $ativo_usuario = null,
        $adm_usuario = null,
        $matricula_usuario = null,
        $cpf_usuario = null,
        $telefone_usuario = null,
        $codigo_voto_usuario = null,
        $data_codigo_expiracao = null,
        $ultimo_acesso_usuario = null,
        $id_usuario = 0
    ) {
        $this->id_usuario = $id_usuario;
        $this->nome_usuario = $nome_usuario;
        $this->sobrenome_usuario = $sobrenome_usuario;
        $this->email_usuario = $email_usuario;
        $this->senha_usuario = $senha_usuario;
        $this->data_contratacao_usuario = $data_contratacao_usuario;
        $this->data_nascimento_usuario = $data_nascimento_usuario;
        $this->ativo_usuario = $ativo_usuario;
        $this->adm_usuario = $adm_usuario;
        $this->matricula_usuario = $matricula_usuario;
        $this->cpf_usuario = $cpf_usuario;
        $this->telefone_usuario = $telefone_usuario;
        $this->codigo_voto_usuario = $codigo_voto_usuario;
        $this->data_codigo_expiracao = $data_codigo_expiracao;
        $this->ultimo_acesso_usuario = $ultimo_acesso_usuario;
    }

    // --- MÉTODOS GETTERS ---

    public function getIdUsuario() {
        return $this->id_usuario;
    }

    public function getNomeUsuario() {
        return $this->nome_usuario;
    }

    public function getSobrenomeUsuario() {
        return $this->sobrenome_usuario;
    }

    // Método auxiliar para pegar nome completo
    public function getNomeCompleto() {
        return $this->nome_usuario . ' ' . $this->sobrenome_usuario;
    }

    public function getEmailUsuario() {
        return $this->email_usuario;
    }

    public function getSenhaUsuario() {
        return $this->senha_usuario;
    }

    public function getDataNascimentoUsuario() {
        return $this->data_nascimento_usuario;
    }

    public function getDataContratacaoUsuario() {
        return $this->data_contratacao_usuario;
    }

    public function getAtivoUsuario() {
        return $this->ativo_usuario;
    }

    public function getAdmUsuario() {
        return $this->adm_usuario;
    }

    public function getMatriculaUsuario() {
        return $this->matricula_usuario;
    }

    public function getCpfUsuario() {
        return $this->cpf_usuario;
    }

    public function getTelefoneUsuario() {
        return $this->telefone_usuario;
    }

    public function getCodigoVotoUsuario() {
        return $this->codigo_voto_usuario;
    }

    public function getDataCodigoExpiracao() {
        return $this->data_codigo_expiracao;
    }

    public function getUltimoAcessoUsuario() {
        return $this->ultimo_acesso_usuario;
    }
}