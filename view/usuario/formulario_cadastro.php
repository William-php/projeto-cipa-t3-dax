<?php
$content = '
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Criar Novo Usuário</h2>
        <a href="/code/cipa-t3/admin" class="text-blue-600 hover:text-blue-800">
            ← Voltar para Dashboard
        </a>
    </div>

    <form action="/code/cipa-t3/usuario/cadastro" method="POST" onsubmit="return validateForm(this)">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nome_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Nome *
                </label>
                <input 
                    type="text" 
                    id="nome_usuario" 
                    name="nome_usuario" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Nome do usuário"
                >
            </div>

            <div>
                <label for="sobrenome_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Sobrenome *
                </label>
                <input 
                    type="text" 
                    id="sobrenome_usuario" 
                    name="sobrenome_usuario" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Sobrenome do usuário"
                >
            </div>

            <div>
                <label for="email_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input 
                    type="email" 
                    id="email_usuario" 
                    name="email_usuario" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="email@exemplo.com"
                >
            </div>

            <div>
                <label for="matricula_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Matrícula *
                </label>
                <input 
                    type="text" 
                    id="matricula_usuario" 
                    name="matricula_usuario" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Número da matrícula"
                >
            </div>

            <div>
                <label for="cpf_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    CPF *
                </label>
                <input 
                    type="text" 
                    id="cpf_usuario" 
                    name="cpf_usuario" 
                    required
                    maxlength="14"
                    oninput="maskCPF(this)"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="000.000.000-00"
                >
            </div>

            <div>
                <label for="telefone_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Telefone
                </label>
                <input 
                    type="text" 
                    id="telefone_usuario" 
                    name="telefone_usuario" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="(00) 00000-0000"
                >
            </div>

            <div>
                <label for="senha_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Senha *
                </label>
                <input 
                    type="password" 
                    id="senha_usuario" 
                    name="senha_usuario" 
                    required
                    minlength="6"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Mínimo 6 caracteres"
                >
            </div>

            <div>
                <label for="confirmar_senha" class="block text-sm font-medium text-gray-700 mb-1">
                    Confirmar Senha *
                </label>
                <input 
                    type="password" 
                    id="confirmar_senha" 
                    name="confirmar_senha" 
                    required
                    minlength="6"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Repita a senha"
                >
            </div>

            <div>
                <label for="data_nascimento_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Data de Nascimento
                </label>
                <input 
                    type="date" 
                    id="data_nascimento_usuario" 
                    name="data_nascimento_usuario" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <div>
                <label for="data_contratacao_usuario" class="block text-sm font-medium text-gray-700 mb-1">
                    Data de Contratação
                </label>
                <input 
                    type="date" 
                    id="data_contratacao_usuario" 
                    name="data_contratacao_usuario" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
        </div>

        <div class="mt-6 space-y-4">
            <div class="flex items-center space-x-6">
                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="adm_usuario" 
                        value="1"
                        class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <span class="text-sm text-gray-700">Usuário Administrador</span>
                </label>

                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="ativo_usuario" 
                        value="1"
                        checked
                        class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <span class="text-sm text-gray-700">Usuário Ativo</span>
                </label>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-800 mb-2">Informações Importantes:</h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• A senha será armazenada de forma criptografada</li>
                    <li>• Usuários administradores têm acesso ao painel de controle</li>
                    <li>• CPF e Matrícula devem ser únicos no sistema</li>
                    <li>• Usuários inativos não podem acessar o sistema</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <button 
                type="submit" 
                class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium"
            >
                Criar Usuário
            </button>
            
            <a href="/code/cipa-t3/admin" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 transition duration-200 font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById("confirmar_senha").addEventListener("input", function() {
    const senha = document.getElementById("senha_usuario").value;
    const confirmar = this.value;
    
    if (senha !== confirmar) {
        this.setCustomValidity("As senhas não coincidem");
    } else {
        this.setCustomValidity("");
    }
});

document.getElementById("cpf_usuario").addEventListener("blur", function() {
    const cpf = this.value.replace(/[^\d]/g, "");
    if (cpf.length === 11 && !validateCPF(cpf)) {
        this.setCustomValidity("CPF inválido");
    } else {
        this.setCustomValidity("");
    }
});

function validateForm(formId) {
    const form = document.getElementById(formId) || document.querySelector("form");
    if (!form) return true;

    const senha = form.senha_usuario.value;
    const confirmar = form.confirmar_senha.value;
    
    if (senha !== confirmar) {
        alert("As senhas não coincidem!");
        return false;
    }

    const cpf = form.cpf_usuario.value.replace(/[^\d]/g, "");
    if (cpf.length === 11 && !validateCPF(cpf)) {
        alert("CPF inválido!");
        return false;
    }

    return true;
}
</script>
';

include __DIR__ . '/../layout.php';
?>
