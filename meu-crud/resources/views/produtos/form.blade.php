<!-- produtos/form.blade.php -->

<div class="space-y-4">
    <!-- Nome -->
    <div>
        <label for="nome" class="block text-sm font-medium text-pink-600 dark:text-pink-400">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome ?? '') }}"
            class="mt-1 block w-full rounded-lg border border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900 text-pink-900 dark:text-pink-100 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 dark:focus:ring-pink-400">
    </div>

    <!-- Descrição -->
    <div>
        <label for="descricao" class="block text-sm font-medium text-pink-600 dark:text-pink-400">Descrição</label>
        <textarea name="descricao" id="descricao" rows="4"
            class="mt-1 block w-full rounded-lg border border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900 text-pink-900 dark:text-pink-100 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 dark:focus:ring-pink-400">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
    </div>

    <!-- Preço -->
    <div>
        <label for="preco" class="block text-sm font-medium text-pink-600 dark:text-pink-400">Preço</label>
        <input type="number" name="preco" id="preco" step="0.01" value="{{ old('preco', $produto->preco ?? '') }}"
            class="mt-1 block w-full rounded-lg border border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900 text-pink-900 dark:text-pink-100 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 dark:focus:ring-pink-400">
    </div>

    <!-- Data de Validade -->
    <div>
        <label for="data_validade" class="block text-sm font-medium text-pink-600 dark:text-pink-400">Data de Validade</label>
        <input type="date" name="data_validade" id="data_validade" value="{{ old('data_validade', $produto->data_validade ?? '') }}"
            class="mt-1 block w-full rounded-lg border border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900 text-pink-900 dark:text-pink-100 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 dark:focus:ring-pink-400">
    </div>

    <!-- Ativo -->
    <div class="flex items-center space-x-2">
        <input type="checkbox" name="ativo" id="ativo" {{ old('ativo', $produto->ativo ?? false) ? 'checked' : '' }}
            class="rounded border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900 text-pink-600 dark:text-pink-400 shadow-sm focus:ring-pink-500">
        <label for="ativo" class="text-sm font-medium text-pink-600 dark:text-pink-400">Ativo</label>
    </div>
</div>
