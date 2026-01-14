<?php
$dadosTemp = $_SESSION['votacao_temp'] ?? [];
$candidatos = $candidatos ?? [];

$content = '
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Cédula de Votação</h2>
            <p class="text-gray-600 mt-2">Eleição: ' . htmlspecialchars($dadosTemp[\'eleicao_titulo\']) . '</p>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-green-800 mb-2">Eleitor Identificado:</h3>
            <div class="text-sm text-green-700">
                <p><strong>Nome:</strong> ' . htmlspecialchars($dadosTemp[\'nome\']) . ' ' . htmlspecialchars($dadosTemp[\'sobrenome\']) . '</p>
                <p><strong>CPF:</strong> ' . htmlspecialchars($dadosTemp[\'cpf\']) . '</p>
                <p><strong>Código de Voto:</strong> <span class="font-mono bg-green-100 px-2 py-1 rounded">' . htmlspecialchars($dadosTemp[\'codigo_voto\']) . '</span></p>
            </div>
        </div>

        <form action="/code/cipa-t3/votar/registrar" method="POST" id="votoForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                ' . (empty($candidatos) ? '
                <div class="col-span-full text-center py-8">
                    <p class="text-gray-500">Nenhum candidato cadastrado para esta eleição.</p>
                </div>
                ' : '
                ' . implode('', array_map(function($candidato) {
                    return '
                    <div class="border rounded-lg p-4 hover:border-blue-500 transition cursor-pointer" onclick="selecionarCandidato(' . $candidato['id_candidato'] . ')">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto mb-3 bg-gray-200 rounded-full flex items-center justify-center">
                                ' . ($candidato['foto_candidato'] ? 
                                    '<img src="' . htmlspecialchars($candidato['foto_candidato']) . '" alt="Foto" class="w-full h-full object-cover rounded-full">' :
                                    '<svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>'
                                ) . '
                            </div>
                            <div class="font-bold text-lg text-blue-600">Nº ' . htmlspecialchars($candidato['numero_candidato']) . '</div>
                            <div class="text-sm font-medium">' . htmlspecialchars($candidato['nome_usuario']) . ' ' . htmlspecialchars($candidato['sobrenome_usuario']) . '</div>
                            <input type="radio" name="id_candidato" value="' . $candidato['id_candidato'] . '" class="sr-only" id="candidato_' . $candidato['id_candidato'] . '">
                        </div>
                    </div>';
                }, $candidatos)) . '
                ') . '
            </div>

            <div class="border-t pt-6">
                <div class="flex items-center justify-center mb-4">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="voto_branco" value="1" class="mr-2" id="voto_branco">
                        <span class="text-gray-700">Votar em Branco</span>
                    </label>
                </div>

                <div class="flex space-x-4">
                    <button 
                        type="button" 
                        onclick="confirmarVoto()" 
                        class="flex-1 bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700 transition duration-200 font-medium text-lg"
                    >
                        Confirmar Voto
                    </button>
                    
                    <a href="/code/cipa-t3/" class="flex-1 bg-gray-300 text-gray-700 py-3 px-6 rounded-md hover:bg-gray-400 transition duration-200 font-medium text-lg text-center">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function selecionarCandidato(idCandidato) {
    // Remove seleção anterior
    document.querySelectorAll(\'input[name="id_candidato"]\').forEach(input => {
        input.checked = false;
    });
    document.getElementById(\'voto_branco\').checked = false;
    
    // Seleciona o candidato
    document.getElementById(\'candidato_\' + idCandidato).checked = true;
    
    // Atualiza estilo visual
    document.querySelectorAll(\'.border\').forEach(el => {
        el.classList.remove(\'border-blue-500\', \'bg-blue-50\');
    });
    
    const selectedCard = document.getElementById(\'candidato_\' + idCandidato).closest(\'.border\');
    selectedCard.classList.add(\'border-blue-500\', \'bg-blue-50\');
}

function confirmarVoto() {
    const form = document.getElementById(\'votoForm\');
    const candidatoSelecionado = document.querySelector(\'input[name="id_candidato"]:checked\');
    const votoBranco = document.getElementById(\'voto_branco\').checked;
    
    if (!candidatoSelecionado && !votoBranco) {
        alert(\'Por favor, selecione um candidato ou vote em branco.\');
        return;
    }
    
    if (confirm(\'Tem certeza que deseja confirmar seu voto? Esta ação não pode ser desfeita.\')) {
        form.submit();
    }
}

// Selecionar voto em branco
document.getElementById(\'voto_branco\').addEventListener(\'change\', function() {
    if (this.checked) {
        document.querySelectorAll(\'input[name="id_candidato"]\').forEach(input => {
            input.checked = false;
        });
        document.querySelectorAll(\'.border\').forEach(el => {
            el.classList.remove(\'border-blue-500\', \'bg-blue-50\');
        });
    }
});
</script>
';

include __DIR__ . '/../layout.php';
?>
