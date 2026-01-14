<?php
$dados = $_SESSION['voto_sucesso'] ?? [];

$content = '
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Voto Registrado!</h2>
        <p class="text-gray-600 mt-2">Seu voto foi confirmado com sucesso</p>
    </div>

    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-green-800 mb-3 text-center">Comprovante de Voto</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="font-medium">Eleitor:</span>
                <span>' . htmlspecialchars($dados[\'nome\']) . ' ' . htmlspecialchars($dados[\'sobrenome\']) . '</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">CPF:</span>
                <span>' . htmlspecialchars($dados[\'cpf\']) . '</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Eleição:</span>
                <span>' . htmlspecialchars($dados[\'eleicao\']) . '</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Tipo de Voto:</span>
                <span>' . htmlspecialchars($dados[\'tipo_voto\']) . '</span>
            </div>
            ' . ($dados[\'tipo_voto\'] === 'Candidato' ? '
            <div class="flex justify-between">
                <span class="font-medium">Candidato:</span>
                <span>' . htmlspecialchars($dados[\'candidato\']) . '</span>
            </div>' : '') . '
            <div class="flex justify-between">
                <span class="font-medium">Data/Hora:</span>
                <span>' . htmlspecialchars($dados[\'data_hora\']) . '</span>
            </div>
        </div>
    </div>

    <div class="border-t pt-4">
        <p class="text-center text-sm text-gray-600 mb-4">
            Guarde este comprovante como registro da sua participação
        </p>
        
        <div class="flex space-x-4">
            <button 
                onclick="printCertificate()" 
                class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-medium no-print"
            >
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimir
            </button>
            
            <a href="/code/cipa-t3/" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 transition duration-200 font-medium text-center no-print">
                Página Inicial
            </a>
        </div>
    </div>
</div>

<!-- Print Version -->
<div class="print-only">
    <div style="text-align: center; padding: 40px;">
        <h1 style="font-size: 24px; margin-bottom: 30px;">COMPROVANTE DE VOTAÇÃO</h1>
        
        <div style="border: 2px solid #333; padding: 30px; max-width: 400px; margin: 0 auto;">
            <p style="margin-bottom: 15px;"><strong>Eleitor:</strong> ' . htmlspecialchars($dados[\'nome\']) . ' ' . htmlspecialchars($dados[\'sobrenome\']) . '</p>
            <p style="margin-bottom: 15px;"><strong>CPF:</strong> ' . htmlspecialchars($dados[\'cpf\']) . '</p>
            <p style="margin-bottom: 15px;"><strong>Eleição:</strong> ' . htmlspecialchars($dados[\'eleicao\']) . '</p>
            <p style="margin-bottom: 15px;"><strong>Tipo de Voto:</strong> ' . htmlspecialchars($dados[\'tipo_voto\']) . '</p>
            ' . ($dados[\'tipo_voto\'] === 'Candidato' ? '<p style="margin-bottom: 15px;"><strong>Candidato:</strong> ' . htmlspecialchars($dados[\'candidato\']) . '</p>' : '') . '
            <p style="margin-bottom: 15px;"><strong>Data/Hora:</strong> ' . htmlspecialchars($dados[\'data_hora\']) . '</p>
            <p style="margin-bottom: 15px;"><strong>Código de Autenticação:</strong> ' . substr(md5($dados[\'cpf\'] . $dados[\'data_hora\']), 0, 8) . '</p>
        </div>
        
        <p style="margin-top: 30px; font-size: 12px;">
            Emitido em ' . date(\'d/m/Y H:i:s\') . ' - Sistema de Eleições CIPA
        </p>
    </div>
</div>

<div class="max-w-md mx-auto mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h3 class="font-semibold text-blue-800 mb-2">Importante:</h3>
    <ul class="text-sm text-blue-700 space-y-1">
        <li>• Seu voto é secreto e foi registrado com sucesso</li>
        <li>• Este comprovante prova sua participação na eleição</li>
        <li>• Guarde-o para seus registros pessoais</li>
        <li>• Agradecemos sua participação democrática!</li>
    </ul>
</div>
';

// Limpa a sessão após exibir
unset($_SESSION['voto_sucesso']);

include __DIR__ . '/../layout.php';
?>
