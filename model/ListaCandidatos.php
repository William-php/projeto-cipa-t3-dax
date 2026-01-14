<?php

class ListaCandidatos {
    public $id_lista_candidato;
    public $candidato_fk;
    public $eleicao_fk;
    public $data_registro_lista_candidato;
    public $quantidade_votos_lista_candidato;

    public function __construct(
        $candidato_fk = null,
        $eleicao_fk = null,
        $data_registro_lista_candidato = null,
        $quantidade_votos_lista_candidato = null,
        $id_lista_candidato = null
    ) {
        $this->candidato_fk = $candidato_fk;
        $this->eleicao_fk = $eleicao_fk;
        $this->data_registro_lista_candidato = $data_registro_lista_candidato;
        $this->quantidade_votos_lista_candidato = $quantidade_votos_lista_candidato;
        $this->id_lista_candidato = $id_lista_candidato;
    }


    /**
     * Get the value of id_lista_candidato
     */ 
    public function getId_lista_candidato() {
        return $this->id_lista_candidato;
    }

    /**
     * Get the value of candidato_fk
     */ 
    public function getCandidato_fk() {
        return $this->candidato_fk;
    }

    /**
     * Get the value of eleicao_fk
     */ 
    public function getEleicao_fk() {
        return $this->eleicao_fk;
    }

    /**
     * Get the value of data_registro_lista_candidato
     */ 
    public function getData_registro_lista_candidato() {
        return $this->data_registro_lista_candidato;
    }

    /**
     * Get the value of quantidade_votos_lista_candidato
     */ 
    public function getQuantidade_votos_lista_candidato() {
        return $this->quantidade_votos_lista_candidato;
    }
}
