<x-layouts.app>
    <div class="max-w-2xl mx-auto p-6 bg-white dark:bg-gray-900 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">Editar Produto</h1>

        <form action="{{ route('produtos.update', $produto) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @include('produtos.form') <!-- campos do formulário -->

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition-colors duration-200">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
