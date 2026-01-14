<?php

class Voto
{
    public $id_voto;
    public $funcionario_fk;
    public $eleicao_fk;
    public $data_hora_voto;

    public function __construct(
        $funcionario_fk = null,
        $eleicao_fk = null,
        $data_hora_voto = null,
        $id_voto = null
    ) {
        $this->id_voto = $id_voto;
        $this->funcionario_fk = $funcionario_fk;
        $this->eleicao_fk = $eleicao_fk;
        $this->data_hora_voto = $data_hora_voto;
        $this->id_voto = $id_voto;
    }

    

    

    /**
     * Get the value of id_voto
     */ 
    public function getId_voto() {
        return $this->id_voto;
    }

    /**
     * Get the value of funcionario_fk
     */ 
    public function getFuncionario_fk() {
        return $this->funcionario_fk;
    }

    /**
     * Get the value of eleicao_fk
     */ 
    public function getEleicao_fk() {
        return $this->eleicao_fk;
    }

    /**
     * Get the value of data_hora_voto
     */ 
    public function getData_hora_voto() {
        return $this->data_hora_voto;
    }
}
