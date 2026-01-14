<?php
    if (isset($_SESSION["lista_usuario"])) {
        $usuarios = $_SESSION["lista_usuario"];
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
</head>
<body>

    <h1>Gerenciar Usuários</h1>
    
    <a href="/code/cipa-t3/usuario/cadastro">Cadastrar Novo Usuário</a>
    <br><br>
    <?php if (empty($usuarios)): ?>
        <p>Não há usuários cadastrados no sistema!</p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nome Completo</th>
                <th>Matrícula</th>
                <th>E-mail</th>
                <th>Data de Contratação</th>
                <th>Data de Nascimento</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo $usuario->getNomeUsuario() . " " . $usuario->getSobrenomeUsuario()?></td>
                    <td><?php echo $usuario->getMatriculaUsuario()?></td>
                    <td><?php echo $usuario->getEmailUsuario()?></td>
                    <td><?php echo $usuario->getDataContratacaoUsuario()?></td>
                    <td><?php echo $usuario->getDataNascimentoUsuario()?></td>
                    <td>
                        <a href="/code/cipa-t3/usuario/edita?id_usuario=<?php echo $usuario->getIdUsuario();?>">Editar</a>
                    </td>
                </tr>
            <?php endforeach;?>
        </tbody>
    </table>
    <?php endif;?>
    

</body>
</html>