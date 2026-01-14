<?php

class Documento {
    public $id_documento;
    public $eleicao_fk;
    public $titulo_documento;
    public $tipo_documento;
    public $arquivo_documento;
    public $data_registro_documento;
    public $data_inicio_documento;
    public $data_fim_documento;

    public function __construct(
        $eleicao_fk = null, 
        $titulo_documento = null,
        $tipo_documento = null,
        $arquivo_documento = null,
        $data_registro_documento = null,
        $data_inicio_documento = null,
        $data_fim_documento = null,
        $id_documento = null
    ) {
        $this->eleicao_fk = $eleicao_fk;
        $this->titulo_documento = $titulo_documento;
        $this->tipo_documento = $tipo_documento;
        $this->arquivo_documento = $arquivo_documento;
        $this->data_registro_documento = $data_registro_documento;
        $this->data_inicio_documento = $data_inicio_documento;
        $this->data_fim_documento = $data_fim_documento;
        $this->id_documento = $id_documento;
    }
    
    /**
     * Get the value of id_documento
     */ 
    public function getId_documento() {
        return $this->id_documento;
    }

    /**
     * Get the value of eleicao_fk
     */ 
    public function getEleicao_fk() {
        return $this->eleicao_fk;
    }

    /**
     * Get the value of titulo_documento
     */ 
    public function getTitulo_documento() {
        return $this->titulo_documento;
    }

    /**
     * Get the value of tipo_documento
     */ 
    public function getTipo_documento() {
        return $this->tipo_documento;
    }

    /**
     * Get the value of arquivo_documento
     */ 
    public function getArquivo_documento() {
        return $this->arquivo_documento;
    }

    /**
     * Get the value of data_registro_documento
     */ 
    public function getData_registro_documento() {
        return $this->data_registro_documento;
    }

    /**
     * Get the value of data_inicio_documento
     */ 
    public function getData_inicio_documento() {
        return $this->data_inicio_documento;
    }

    /**
     * Get the value of data_fim_documento
     */ 
    public function getData_fim_documento() {
        return $this->data_fim_documento;
    }
}
