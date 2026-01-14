<?php
$content = '
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Candidatura para Eleição CIPA</h2>
        <a href="/code/cipa-t3/" class="text-blue-600 hover:text-blue-800">
            ← Voltar para Home
        </a>
    </div>

    <!-- Etapa 1: Validação -->
    <div id="etapa1" class="mb-8">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-blue-800 mb-2">Etapa 1: Validação de Dados</h3>
            <p class="text-sm text-blue-700">
                Para iniciar sua candidatura, precisamos validar seus dados no sistema.
            </p>
        </div>

        <form id="formValidacao" onsubmit="return validarDados(event)">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="matricula" class="block text-sm font-medium text-gray-700 mb-1">
                        Matrícula *
                    </label>
                    <input 
                        type="text" 
                        id="matricula" 
                        name="matricula" 
                        required
                        placeholder="Digite sua matrícula"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">
                        CPF *
                    </label>
                    <input 
                        type="text" 
                        id="cpf" 
                        name="cpf" 
                        required
                        maxlength="14"
                        oninput="maskCPF(this)"
                        placeholder="000.000.000-00"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>

            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium"
            >
                Validar Dados
            </button>
        </form>
    </div>

    <!-- Etapa 2: Formulário de Candidatura (inicialmente oculta) -->
    <div id="etapa2" class="hidden">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-green-800 mb-2">Etapa 2: Dados da Candidatura</h3>
            <p class="text-sm text-green-700">
                Seus dados foram validados! Agora preencha as informações da sua candidatura.
            </p>
        </div>

        <form action="/code/cipa-t3/candidatura/validar" method="POST" enctype="multipart/form-data" onsubmit="return validarCandidatura(event)">
            <input type="hidden" id="hidden_matricula" name="matricula_usuario">
            <input type="hidden" id="hidden_cpf" name="cpf_usuario">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="foto_candidato" class="block text-sm font-medium text-gray-700 mb-1">
                        Foto 3x4 *
                    </label>
                    <input 
                        type="file" 
                        id="foto_candidato" 
                        name="foto_candidato" 
                        accept="image/jpeg,image/png,image/gif"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG, GIF. Tamanho máximo: 5MB</p>
                </div>

                <div>
                    <label for="numero_candidato" class="block text-sm font-medium text-gray-700 mb-1">
                        Número de Candidato *
                    </label>
                    <input 
                        type="text" 
                        id="numero_candidato" 
                        name="numero_candidato" 
                        required
                        maxlength="5"
                        pattern="[0-9]{5}"
                        placeholder="00000"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <p class="text-xs text-gray-500 mt-1">Digite exatamente 5 números</p>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-yellow-800 mb-2">Informações Importantes:</h3>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• A foto deve ser tipo 3x4 (retrato)</li>
                    <li>• O número deve ter exatamente 5 dígitos</li>
                    <li>• Cada número só pode ser usado por um candidato</li>
                    <li>• Após aprovado, você não poderá alterar os dados</li>
                    <li>• Sua candidatura ficará "AGUARDANDO APROVAÇÃO"</li>
                </ul>
            </div>

            <div class="flex space-x-4">
                <button 
                    type="submit" 
                    class="flex-1 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200 font-medium"
                >
                    Enviar Candidatura
                </button>
                
                <button 
                    type="button" 
                    onclick="voltarEtapa1()"
                    class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 transition duration-200 font-medium"
                >
                    Voltar
                </button>
            </div>
        </form>
    </div>

    <!-- Mensagem de carregamento -->
    <div id="loading" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <span>Validando dados...</span>
        </div>
    </div>
</div>

<script>
// Máscara para CPF
function maskCPF(input) {
    let value = input.value.replace(/\D/g, "");
    if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
    }
    input.value = value;
}

// Validação de CPF
function validateCPF(cpf) {
    cpf = cpf.replace(/\D/g, "");
    if (cpf.length !== 11) return false;
    
    // Verifica se todos os dígitos são iguais
    if (/^(\d)\1{10}$/.test(cpf)) return false;
    
    // Validação do dígito verificador
    let soma = 0;
    for (let i = 0; i < 9; i++) {
        soma += parseInt(cpf.charAt(i)) * (10 - i);
    }
    let resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.charAt(9))) return false;
    
    soma = 0;
    for (let i = 0; i < 10; i++) {
        soma += parseInt(cpf.charAt(i)) * (11 - i);
    }
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.charAt(10))) return false;
    
    return true;
}

// Validação inicial dos dados
function validarDados(event) {
    event.preventDefault();
    
    const matricula = document.getElementById("matricula").value.trim();
    const cpf = document.getElementById("cpf").value.trim();
    
    if (!matricula || !cpf) {
        alert("Preencha todos os campos obrigatórios.");
        return false;
    }
    
    const cpfLimpo = cpf.replace(/\D/g, "");
    if (!validateCPF(cpfLimpo)) {
        alert("CPF inválido!");
        return false;
    }
    
    // Mostra loading
    document.getElementById("loading").classList.remove("hidden");
    
    // Simula validação (em produção, seria uma chamada AJAX)
    setTimeout(() => {
        document.getElementById("loading").classList.add("hidden");
        
        // Simula que o usuário foi encontrado
        document.getElementById("hidden_matricula").value = matricula;
        document.getElementById("hidden_cpf").value = cpf;
        
        // Mostra etapa 2
        document.getElementById("etapa1").classList.add("hidden");
        document.getElementById("etapa2").classList.remove("hidden");
        
        // Scroll para o topo
        window.scrollTo(0, 0);
    }, 1500);
    
    return false;
}

// Validação final da candidatura
function validarCandidatura(event) {
    const foto = document.getElementById("foto_candidato").files[0];
    const numero = document.getElementById("numero_candidato").value.trim();
    
    if (!foto) {
        alert("Selecione uma foto 3x4.");
        return false;
    }
    
    // Validação do arquivo
    if (foto.size > 5 * 1024 * 1024) {
        alert("A foto deve ter no máximo 5MB.");
        return false;
    }
    
    const tiposPermitidos = ["image/jpeg", "image/png", "image/gif"];
    if (!tiposPermitidos.includes(foto.type)) {
        alert("Formato de arquivo inválido. Use JPG, PNG ou GIF.");
        return false;
    }
    
    if (!numero || numero.length !== 5 || !/^\d{5}$/.test(numero)) {
        alert("O número de candidato deve ter exatamente 5 dígitos.");
        return false;
    }
    
    // Simula verificação de número duplicado
    const numerosExistentes = ["12345", "67890", "11111", "22222"]; // Simulação
    if (numerosExistentes.includes(numero)) {
        alert("Este número de candidato já está em uso. Escolha outro número.");
        return false;
    }
    
    return true;
}

// Voltar para etapa 1
function voltarEtapa1() {
    document.getElementById("etapa2").classList.add("hidden");
    document.getElementById("etapa1").classList.remove("hidden");
    window.scrollTo(0, 0);
}

// Limpa formulário ao voltar
document.getElementById("formValidacao").addEventListener("reset", function() {
    document.getElementById("etapa2").classList.add("hidden");
    document.getElementById("etapa1").classList.remove("hidden");
});
</script>
';

include __DIR__ . '/../layout.php';
?>
