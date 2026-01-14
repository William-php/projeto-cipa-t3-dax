<?php
$content = '
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Criar Nova Eleição</h2>
        <a href="/code/cipa-t3/admin/eleicoes" class="text-blue-600 hover:text-blue-800">
            ← Voltar
        </a>
    </div>

    <form action="/code/cipa-t3/admin/eleicao/salvar" method="POST" onsubmit="return validateForm(this)">
        <div class="space-y-4">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                    Título da Eleição *
                </label>
                <input 
                    type="text" 
                    id="titulo" 
                    name="titulo" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Ex: Eleição CIPA 2024/2025"
                >
            </div>

            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-700 mb-1">
                    Descrição
                </label>
                <textarea 
                    id="descricao" 
                    name="descricao" 
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Descreva o objetivo e detalhes da eleição"
                ></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="data_inicio" class="block text-sm font-medium text-gray-700 mb-1">
                        Data de Início *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="data_inicio" 
                        name="data_inicio" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="data_fim" class="block text-sm font-medium text-gray-700 mb-1">
                        Data de Término *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="data_fim" 
                        name="data_fim" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>

            <div>
                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="permite_branco" 
                        value="1"
                        checked
                        class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <span class="text-sm text-gray-700">Permitir voto em branco</span>
                </label>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h3 class="font-semibold text-yellow-800 mb-2">Informações Importantes:</h3>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• A eleição iniciará como "Inativa" e precisará ser ativada manualmente</li>
                    <li>• Apenas uma eleição pode estar ativa por vez</li>
                    <li>• Eleições com votos não podem ser excluídas</li>
                    <li>• Verifique as datas antes de criar a eleição</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex space-x-4">
            <button 
                type="submit" 
                class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium"
            >
                Criar Eleição
            </button>
            
            <a href="/code/cipa-t3/admin/eleicoes" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 transition duration-200 font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById("data_fim").addEventListener("change", function() {
    const dataInicio = new Date(document.getElementById("data_inicio").value);
    const dataFim = new Date(this.value);
    
    if (dataFim <= dataInicio) {
        alert("A data de término deve ser posterior à data de início.");
        this.value = "";
    }
});

document.getElementById("data_inicio").addEventListener("change", function() {
    const agora = new Date();
    const dataInicio = new Date(this.value);
    
    if (dataInicio < agora) {
        alert("A data de início não pode ser anterior à data atual.");
        this.value = "";
    }
});
</script>
';

include __DIR__ . '/../layout.php';
?>
