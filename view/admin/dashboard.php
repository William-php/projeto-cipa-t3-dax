<?php
$usuarios = $usuarios ?? [];

$content = '
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Usuários</p>
                <p class="text-2xl font-bold text-gray-800">' . count($usuarios) . '</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Usuários Ativos</p>
                <p class="text-2xl font-bold text-gray-800">' . count(array_filter($usuarios, fn($u) => $u->getAtivoUsuario())) . '</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Administradores</p>
                <p class="text-2xl font-bold text-gray-800">' . count(array_filter($usuarios, fn($u) => $u->getAdmUsuario())) . '</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Gestão de Usuários</h3>
            <div class="flex space-x-2">
                <a href="/code/cipa-t3/admin/eleicoes" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition text-sm">
                    Gerenciar Eleições
                </a>
                <a href="/code/cipa-t3/usuario/cadastro" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition text-sm">
                    Novo Usuário
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matrícula</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CPF</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código Voto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                ' . (empty($usuarios) ? '
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        Nenhum usuário encontrado.
                    </td>
                </tr>' : '') . '
                ' . implode('', array_map(function($u) {
                    return '
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . $u->getIdUsuario() . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                ' . htmlspecialchars($u->getNomeUsuario() . ' ' . $u->getSobrenomeUsuario()) . '
                            </div>
                            <div class="text-sm text-gray-500">
                                ' . htmlspecialchars($u->getEmailUsuario() ?? '') . '
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . htmlspecialchars($u->getMatriculaUsuario()) . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . htmlspecialchars($u->getCpfUsuario()) . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . 
                                ($u->getAtivoUsuario() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') . '">
                                ' . ($u->getAtivoUsuario() ? 'Ativo' : 'Inativo') . '
                            </span>
                            ' . ($u->getAdmUsuario() ? '<span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">ADMIN</span>' : '') . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ' . ($u->getCodigoVotoUsuario() ? 
                                '<span class="font-mono bg-blue-100 px-2 py-1 rounded">' . htmlspecialchars($u->getCodigoVotoUsuario()) . '</span>' :
                                '<span class="text-gray-400">Não gerado</span>') . '
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <form method="post" action="/code/cipa-t3/admin/gerar_codigo" class="inline">
                                <input type="hidden" name="id_usuario" value="' . $u->getIdUsuario() . '">
                                <button type="submit" class="text-blue-600 hover:text-blue-900 text-xs">
                                    Gerar Código
                                </button>
                            </form>
                            <button class="text-yellow-600 hover:text-yellow-900 text-xs">
                                Editar
                            </button>
                            <button class="text-red-600 hover:text-red-900 text-xs">
                                ' . ($u->getAtivoUsuario() ? 'Desativar' : 'Ativar') . '
                            </button>
                        </td>
                    </tr>';
                }, $usuarios)) . '
            </tbody>
        </table>
    </div>
</div>
';

include __DIR__ . '/../layout.php';
?>
