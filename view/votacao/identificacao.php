<?php
$content = '
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Votação CIPA</h2>
        <p class="text-gray-600 mt-2">Identifique-se para votar</p>
    </div>

    <form action="/code/cipa-t3/votar/identificar" method="POST" onsubmit="return validateForm(this)">
        <div class="space-y-4">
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="000.000.000-00"
                >
            </div>

            <div>
                <label for="matricula" class="block text-sm font-medium text-gray-700 mb-1">
                    Matrícula *
                </label>
                <input 
                    type="text" 
                    id="matricula" 
                    name="matricula" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Sua matrícula na empresa"
                >
            </div>
        </div>

        <div class="mt-6">
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium"
            >
                Acessar Votação
            </button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <a href="/code/cipa-t3/" class="text-blue-600 hover:text-blue-800 text-sm">
            ← Voltar para página inicial
        </a>
    </div>
</div>

<div class="max-w-md mx-auto mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h3 class="font-semibold text-blue-800 mb-2">Informações sobre a Votação:</h3>
    <ul class="text-sm text-blue-700 space-y-1">
        <li>• Você não precisa de senha para votar</li>
        <li>• Apenas funcionários cadastrados podem votar</li>
        <li>• Cada pessoa pode votar apenas uma vez</li>
        <li>• Seu voto é secreto e confidencial</li>
        <li>• Você receberá um comprovante ao final</li>
    </ul>
</div>

<div class="max-w-md mx-auto mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <h3 class="font-semibold text-yellow-800 mb-2">Proteja seu Voto:</h3>
    <p class="text-sm text-yellow-700">
        Não compartilhe seus dados de acesso. Cada voto é pessoal e intransferível.
    </p>
</div>
';

include __DIR__ . '/../layout.php';
?>
