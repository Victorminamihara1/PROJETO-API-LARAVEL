<x-layouts.app>
    <div class="max-w-3xl mx-auto bg-pink-50 dark:bg-pink-900 rounded-lg shadow-md p-6 mt-6">
        <h1 class="text-3xl font-bold mb-4 text-pink-600 dark:text-pink-300">{{ $produto->nome }}</h1>

        <div class="space-y-2 text-gray-700 dark:text-gray-300">
            <p><span class="font-semibold">Descrição:</span> {{ $produto->descricao }}</p>
            <p><span class="font-semibold">Preço:</span> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
            <p><span class="font-semibold">Data de Validade:</span> {{ $produto->data_validade }}</p>
            <p>
                <span class="font-semibold">Status:</span>
                <span class="px-2 py-1 rounded-full text-sm font-semibold
                    {{ $produto->ativo ? 'bg-pink-200 text-pink-800 dark:bg-pink-700 dark:text-pink-200' : 'bg-pink-100 text-pink-600 dark:bg-pink-800 dark:text-pink-300' }}">
                    {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                </span>
            </p>
        </div>

        <div class="mt-6">
            <a href="{{ route('produtos.index') }}"
               class="bg-pink-500 hover:bg-pink-600 dark:bg-pink-500 dark:hover:bg-pink-400 text-white px-4 py-2 rounded shadow">
               Voltar
            </a>
        </div>
    </div>
</x-layouts.app>
