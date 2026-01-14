<?php

class Eleicao
{
    public $id_eleicao;
    public $titulo_eleicao;
    public $descricao_eleicao;
    public $data_registro_eleicao;
    public $data_inicio_eleicao;
    public $data_fim_eleicao;
    public $ativo_eleicao;
    public $status_eleicao;
    public $permite_voto_branco;

    public function __construct(
        $titulo_eleicao = null,
        $descricao_eleicao = null,
        $data_registro_eleicao = null,
        $data_inicio_eleicao = null,
        $data_fim_eleicao = null,
        $ativo_eleicao = null,
        $status_eleicao = null,
        $permite_voto_branco = null,
        $id_eleicao = null
    ) {
        $this->titulo_eleicao = $titulo_eleicao;
        $this->descricao_eleicao = $descricao_eleicao;
        $this->data_registro_eleicao = $data_registro_eleicao;
        $this->data_inicio_eleicao = $data_inicio_eleicao;
        $this->data_fim_eleicao = $data_fim_eleicao;
        $this->ativo_eleicao = $ativo_eleicao;
        $this->status_eleicao = $status_eleicao;
        $this->permite_voto_branco = $permite_voto_branco;
        $this->id_eleicao = $id_eleicao;
    }

    public function getIdEleicao() {
        return $this->id_eleicao;
    }

    public function getTituloEleicao() {
        return $this->titulo_eleicao;
    }

    public function getDescricaoEleicao() {
        return $this->descricao_eleicao;
    }

    public function getDataRegistroEleicao() {
        return $this->data_registro_eleicao;
    }

    public function getDataInicioEleicao() {
        return $this->data_inicio_eleicao;
    }

    public function getDataFimEleicao() {
        return $this->data_fim_eleicao;
    }

    public function getAtivoEleicao() {
        return $this->ativo_eleicao;
    }

    public function getStatusEleicao() {
        return $this->status_eleicao;
    }

    public function getPermiteVotoBranco() {
        return $this->permite_voto_branco;
    }

    
}
