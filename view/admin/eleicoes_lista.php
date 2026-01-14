<?php
$eleicoes = $eleicoes ?? [];

$content = '
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Gestão de Eleições</h3>
            <a href="/code/cipa-t3/admin/eleicao/criar" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition text-sm">
                Nova Eleição
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Período</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voto Branco</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                ' . (empty($eleicoes) ? '
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Nenhuma eleição encontrada. 
                        <a href="/code/cipa-t3/admin/eleicao/criar" class="text-blue-600 hover:text-blue-800">Criar primeira eleição</a>
                    </td>
                </tr>' : '') . '
                ' . implode('', array_map(function($eleicao) {
                    $agora = new DateTime();
                    $dataInicio = new DateTime($eleicao->getDataInicioEleicao());
                    $dataFim = new DateTime($eleicao->getDataFimEleicao());
                    $status = 'Agendada';
                    
                    if ($agora >= $dataInicio && $agora <= $dataFim) {
                        $status = 'Em Andamento';
                    } elseif ($agora > $dataFim) {
                        $status = 'Encerrada';
                    }
                    
                    return '
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . $eleicao->getIdEleicao() . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                ' . htmlspecialchars($eleicao->getTituloEleicao()) . '
                            </div>
                            <div class="text-sm text-gray-500">
                                ' . (strlen($eleicao->getDescricaoEleicao() ?? '') > 50 ? 
                                    substr(htmlspecialchars($eleicao->getDescricaoEleicao()), 0, 50) . '...' :
                                    htmlspecialchars($eleicao->getDescricaoEleicao() ?? '')) . '
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . date('d/m/Y H:i', strtotime($eleicao->getDataInicioEleicao())) . '<br>
                            ' . date('d/m/Y H:i', strtotime($eleicao->getDataFimEleicao())) . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . 
                                ($eleicao->getAtivoEleicao() ? 'bg-green-100 text-green-800' : 
                                 ($status === 'Encerrada' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800')) . '">
                                ' . ($eleicao->getAtivoEleicao() ? 'Ativa' : $status) . '
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . ($eleicao->getPermiteVotoBranco() ? 
                                '<span class="text-green-600">Sim</span>' : 
                                '<span class="text-red-600">Não</span>') . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="/code/cipa-t3/admin/eleicao/detalhes/' . $eleicao->getIdEleicao() . '" 
                               class="text-blue-600 hover:text-blue-900">
                                Detalhes
                            </a>
                            ' . ($eleicao->getAtivoEleicao() ? 
                                '<a href="/code/cipa-t3/admin/eleicao/desativar/' . $eleicao->getIdEleicao() . '" 
                                   class="text-yellow-600 hover:text-yellow-900"
                                   onclick="return confirm(\'Desativar esta eleição?\')">
                                    Desativar
                                </a>' :
                                '<a href="/code/cipa-t3/admin/eleicao/ativar/' . $eleicao->getIdEleicao() . '" 
                                   class="text-green-600 hover:text-green-900"
                                   onclick="return confirm(\'Ativar esta eleição? Ela se tornará a eleição ativa atual.\')">
                                    Ativar
                                </a>') . '
                            <a href="/code/cipa-t3/admin/eleicao/resultados/' . $eleicao->getIdEleicao() . '" 
                               class="text-purple-600 hover:text-purple-900">
                                Resultados
                            </a>
                            ' . ($status === 'Agendada' ? 
                                '<a href="/code/cipa-t3/admin/eleicao/excluir/' . $eleicao->getIdEleicao() . '" 
                                   class="text-red-600 hover:text-red-900"
                                   onclick="return confirm(\'Excluir esta eleição? Esta ação não pode ser desfeita.\')">
                                    Excluir
                                </a>' : '') . '
                        </td>
                    </tr>';
                }, $eleicoes)) . '
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Eleições</p>
                <p class="text-2xl font-bold text-gray-800">' . count($eleicoes) . '</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Eleições Ativas</p>
                <p class="text-2xl font-bold text-gray-800">' . count(array_filter($eleicoes, fn($e) => $e->getAtivoEleicao())) . '</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Em Andamento</p>
                <p class="text-2xl font-bold text-gray-800">' . count(array_filter($eleicoes, function($e) {
                    $agora = new DateTime();
                    $dataInicio = new DateTime($e->getDataInicioEleicao());
                    $dataFim = new DateTime($e->getDataFimEleicao());
                    return $agora >= $dataInicio && $agora <= $dataFim;
                })) . '</p>
            </div>
        </div>
    </div>
</div>
';

include __DIR__ . '/../layout.php';
?>
