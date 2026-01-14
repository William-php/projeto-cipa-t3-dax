<?php

class BrancoNulo
{
    public $id_branco_nulo;
    public $eleicao_fk;
    public $quantidade_branco;
    public $quantidade_nulo;

    public function __construct(
        $eleicao_fk = null,
        $quantidade_branco = null,
        $quantidade_nulo = null,
        $id_branco_nulo = null
    )
    {
        $this->eleicao_fk = $eleicao_fk;
        $this->quantidade_branco = $quantidade_branco;
        $this->quantidade_nulo = $quantidade_nulo;
        $this->id_branco_nulo = $id_branco_nulo;
    }

    public function getId_branco_nulo() {
        return $this->id_branco_nulo;
    }

    /**
     * Get the value of eleicao_fk
     */ 
    public function getEleicao_fk() {
        return $this->eleicao_fk;
    }

    /**
     * Get the value of quantidade_branco
     */ 
    public function getQuantidade_branco() {
        return $this->quantidade_branco;
    }

    /**
     * Get the value of quantidade_nulo
     */ 
    public function getQuantidade_nulo() {
        return $this->quantidade_nulo;
    }
}
