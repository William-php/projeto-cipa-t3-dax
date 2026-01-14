<?php
    $usuarioEditar; 
    
    if (isset($_SESSION["lista_usuario"])) {
        
        foreach ($_SESSION["lista_usuario"] as $usuario) {
            if ($usuario->getIdUsuario() === $_GET["id_usuario"]) {
                $usuarioEditar = $usuario;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar de Usuário</title>
</head>
<body>

    <h1>Editar de Novo Usuário</h1>

    <form action="/code/cipa-t3/usuario/cadastro" method="POST">
        
        <label for="nome_usuario">Nome:</label><br>
        <input 
            type="text" 
            id="nome_usuario" 
            name="nome_usuario" 
            value="<?php echo $usuario->getNomeUsuario()?>" 
            required>
        <br><br>

        <label for="sobrenome_usuario">Sobrenome:</label><br>
        <input 
            type="text" 
            id="sobrenome_usuario" 
            name="sobrenome_usuario" 
            value="<?php echo $usuario->getSobrenomeUsuario()?>" 
            required><br><br>

        <label for="email_usuario">E-mail:</label><br>
        <input type="email" id="email_usuario" name="email_usuario" required><br><br>

        <label for="senha_usuario">Senha:</label><br>
        <input type="password" id="senha_usuario" name="senha_usuario" required><br><br>

        <label for="matricula_usuario">Matrícula:</label><br>
        <input type="text" id="matricula_usuario" name="matricula_usuario"><br><br>

        <label for="cpf_usuario">CPF:</label><br>
        <input type="text" id="cpf_usuario" name="cpf_usuario" maxlength="14"><br><br>

        <label for="telefone_usuario">Telefone:</label><br>
        <input type="tel" id="telefone_usuario" name="telefone_usuario"><br><br>

        <label for="data_nascimento_usuario">Data de Nascimento:</label><br>
        <input type="date" id="data_nascimento_usuario" name="data_nascimento_usuario"><br><br>

        <label for="data_contratacao_usuario">Data de Contratação:</label><br>
        <input type="date" id="data_contratacao_usuario" name="data_contratacao_usuario"><br><br>

        <label for="ativo_usuario">Usuário Ativo?</label>
        <input type="checkbox" id="ativo_usuario" name="ativo_usuario" value="1" checked><br><br>

        <label for="adm_usuario">É Administrador?</label>
        <input type="checkbox" id="adm_usuario" name="adm_usuario" value="1"><br><br>        

        <button type="submit">Cadastrar Usuário</button>

    </form>
    
</body>
</html>