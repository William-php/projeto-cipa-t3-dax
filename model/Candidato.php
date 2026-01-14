<?php

class Candidato {
    public $id_candidato;
    public $funcionario_fk;
    public $foto_candidato;
    public $numero_candidato;
    public $data_registro_candidato;
    public $ativo_candidato;
    public $status_candidato;

    public function __construct(
        $funcionario_fk = null,
        $foto_candidato = null,
        $numero_candidato = null,
        $data_registro_candidato = null,
        $ativo_candidato = null,
        $status_candidato = "AGUARDANDO APROVAÇAO",
        $id_candidato = null
    ) {
      $this->funcionario_fk = $funcionario_fk;
      $this->foto_candidato = $foto_candidato;
      $this->numero_candidato = $numero_candidato;
      $this->data_registro_candidato = $data_registro_candidato;
      $this->ativo_candidato = $ativo_candidato;
      $this->status_candidato = $status_candidato;
      $this->id_candidato = $id_candidato;
    }

    public function getId_candidato() {
        return $this->id_candidato;
    }

    /**
     * Get the value of funcionario_fk
     */ 
    public function getFuncionario_fk() {
        return $this->funcionario_fk;
    }

    /**
     * Get the value of foto_candidato
     */ 
    public function getFoto_candidato() {
        return $this->foto_candidato;
    }

    /**
     * Get the value of numero_candidato
     */ 
    public function getNumero_candidato() {
        return $this->numero_candidato;
    }

    /**
     * Get the value of data_registro_candidato
     */ 
    public function getData_registro_candidato() {
        return $this->data_registro_candidato;
    }

    /**
     * Get the value of ativo_candidato
     */ 
    public function getAtivo_candidato() {
        return $this->ativo_candidato;
    }

    /**
     * Get the value of status_candidato
     */ 
    public function getStatus_candidato() {
        return $this->status_candidato;
    }
}
