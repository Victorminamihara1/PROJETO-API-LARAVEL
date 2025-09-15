<x-layouts.app>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-pink-600 dark:text-pink-400">Produtos</h1>
        <a href="{{ route('produtos.create') }}"
           class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded shadow">
            Novo Produto
        </a>
    </div>
        <!-- Filtro de Produtos -->
        <form method="GET" action="{{ route('produtos.index') }}" class="mb-4 flex flex-wrap gap-4 items-end bg-gray-50 dark:bg-gray-900 p-4 rounded-lg shadow-md">
            <!-- Nome -->
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Nome</label>
                <input type="text" name="nome" value="{{ request('nome') }}"
                    class="mt-1 block w-full rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
            </div>

            <!-- Status -->
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
                <select name="ativo"
                        class="mt-1 block w-full rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
                    <option value="">Todos</option>
                    <option value="1" {{ request('ativo') === '1' ? 'selected' : '' }}>Ativo</option>
                    <option value="0" {{ request('ativo') === '0' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>

            <!-- Preço mínimo -->
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Preço Min</label>
                <input type="number" step="0.01" name="preco_min" value="{{ request('preco_min') }}"
                    class="mt-1 block w-full rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
            </div>

            <!-- Preço máximo -->
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Preço Max</label>
                <input type="number" step="0.01" name="preco_max" value="{{ request('preco_max') }}"
                    class="mt-1 block w-full rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
            </div>

            <!-- Botão -->
            <div class="flex items-end">
                <button type="submit"
                        class="px-5 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-medium rounded-lg shadow-md transition duration-200">
                    Filtrar
                </button>
            </div>
        </form>


    @if ($produtos->isEmpty())
        <p class="text-gray-600 dark:text-gray-300">Nenhum produto cadastrado.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-pink-50 dark:bg-pink-900 rounded-lg shadow-md overflow-hidden">
                <thead class="bg-pink-200 dark:bg-pink-800 text-pink-800 dark:text-pink-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Nome</th>
                        <th class="px-4 py-2 text-left">Preço</th>
                        <th class="px-4 py-2 text-left">Data</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-200 dark:divide-pink-700">
                @foreach ($produtos as $produto)
                    <tr class="hover:bg-pink-100 dark:hover:bg-pink-800">
                        <td class="px-4 py-2">{{ $produto->nome }}</td>
                        <td class="px-4 py-2">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ $produto->data_validade }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-sm font-semibold 
                                {{ $produto->ativo ? 'bg-pink-200 text-pink-800 dark:bg-pink-700 dark:text-pink-100' : 'bg-pink-100 text-pink-600 dark:bg-pink-800 dark:text-pink-300' }}">
                                {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('produtos.show', $produto) }}"
                               class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded shadow text-sm">Ver</a>
                            <a href="{{ route('produtos.edit', $produto) }}"
                               class="bg-pink-300 hover:bg-pink-400 text-pink-900 px-3 py-1 rounded shadow text-sm">Editar</a>
                            <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Você realmente deseja apagar esse produto? Caso queira, clique em OK')"
                                        class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded shadow text-sm">
                                    Apagar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
