<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Produto;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProdutos = Produto::count();
        $ultimoProduto = Produto::latest()->first();
        $produtosSemana = Produto::where('created_at', '>=', now()->subDays(7))->count();

        return view('dashboard', compact(
            'totalUsers',
            'totalProdutos',
            'ultimoProduto',
            'produtosSemana'
        ));
    }
}