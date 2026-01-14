<?php
    require_once __DIR__ . "/utils/Conexao.php";    
    require_once __DIR__ . "/model/Usuario.php";    
    require_once __DIR__ . "/model/BrancoNulo.php";   
    require_once __DIR__ . "/model/Candidato.php";   
    require_once __DIR__ . "/model/Documento.php";   
    require_once __DIR__ . "/model/Eleicao.php";   
    require_once __DIR__ . "/model/ListaCandidatos.php";   
    require_once __DIR__ . "/model/Voto.php";   
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include "./routes.php";