<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $query = Produto::query();

        // Filtro por nome
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        // Filtro por status
        if ($request->filled('ativo')) {
            $query->where('ativo', $request->ativo);
        }

        // Filtro por preço mínimo
        if ($request->filled('preco_min')) {
            $query->where('preco', '>=', $request->preco_min);
        }

        // Filtro por preço máximo
        if ($request->filled('preco_max')) {
            $query->where('preco', '<=', $request->preco_max);
        }

        // Ordena por nome
        $produtos = $query->orderBy('nome')->get();

        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'required',
            'preco' => 'required|numeric|min:0',
            'data_validade' => 'required|date',
            'ativo' => 'boolean',
        ]);

        Produto::create($validated);

        return redirect()->route('produtos.index')
            ->with('success', 'Produto criado com sucesso!');
    }

    public function show(Produto $produto)
    {
        return view('produtos.show', compact('produto'));
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

   public function update(Request $request, Produto $produto)
    {
    // Validação
    $validated = $request->validate([
        'nome' => 'required|string|max:255',
        'descricao' => 'required|string',
        'preco' => 'required|numeric|min:0',
        'data_validade' => 'required|date',
    ]);

    // Checkbox não envia valor se desmarcado
    $validated['ativo'] = $request->has('ativo');

    // Atualiza o produto
    $produto->update($validated);

    // Redireciona com mensagem de sucesso
    return redirect()->route('produtos.index')
                     ->with('success', 'Produto atualizado com sucesso!');
    }


    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')
            ->with('success', 'Produto deletado com sucesso!');
    }
}
