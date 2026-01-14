<?php
$eleicaoAtiva = $eleicaoAtiva ?? null;
$dadosTemp = $dadosTemp ?? [];

$content = '
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Formulário de Candidatura</h2>
        <p class="text-gray-600 mt-2">Eleição: ' . htmlspecialchars($eleicaoAtiva->getTituloEleicao()) . '</p>
    </div>

    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-green-800 mb-2">Dados Validados:</h3>
        <div class="text-sm text-green-700">
            <p><strong>Nome:</strong> ' . htmlspecialchars($dadosTemp[\'nome\']) . ' ' . htmlspecialchars($dadosTemp[\'sobrenome\']) . '</p>
            <p><strong>CPF:</strong> ' . htmlspecialchars($dadosTemp[\'cpf\']) . '</p>
            <p><strong>Matrícula:</strong> ' . htmlspecialchars($dadosTemp[\'matricula\']) . '</p>
        </div>
    </div>

    <form action="/code/cipa-t3/candidatura/registrar" method="POST" enctype="multipart/form-data" onsubmit="return validateForm(this)">
        <div class="space-y-4">
            <div>
                <label for="numero_candidato" class="block text-sm font-medium text-gray-700 mb-1">
                    Número do Candidato *
                </label>
                <input 
                    type="number" 
                    id="numero_candidato" 
                    name="numero_candidato" 
                    required
                    min="1"
                    max="999"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Escolha seu número (1-999)"
                >
                <p class="text-xs text-gray-500 mt-1">Escolha um número único para esta eleição</p>
            </div>

            <div>
                <label for="foto_candidato" class="block text-sm font-medium text-gray-700 mb-1">
                    Foto 3x4 *
                </label>
                <input 
                    type="file" 
                    id="foto_candidato" 
                    name="foto_candidato" 
                    required
                    accept="image/jpeg,image/png,image/gif"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <p class="text-xs text-gray-500 mt-1">Formatos: JPEG, PNG ou GIF. Tamanho máximo: 5MB</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h3 class="font-semibold text-yellow-800 mb-2">Termo de Compromisso:</h3>
                <p class="text-sm text-yellow-700 mb-3">
                    Ao se candidatar, você concorda em:
                </p>
                <ul class="text-sm text-yellow-700 space-y-1 list-disc list-inside">
                    <li>Participar ativamente das reuniões da CIPA</li>
                    <li>Colaborar com a prevenção de acidentes</li>
                    <li>Representar os funcionários com responsabilidade</li>
                    <li>Cumprir o mandato de acordo com as normas</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <button 
                type="submit" 
                class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium"
            >
                Confirmar Candidatura
            </button>
            
            <a href="/code/cipa-t3/candidatura" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 transition duration-200 font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById("numero_candidato").addEventListener("blur", function() {
    const numero = this.value;
    if (numero && numero >= 1 && numero <= 999) {
        // Aqui você poderia adicionar uma verificação AJAX para verificar se o número já existe
        // Por enquanto, apenas validamos o formato
    }
});
</script>
';

include __DIR__ . '/../layout.php';
?>
