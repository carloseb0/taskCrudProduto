<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::latest()->get();

        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:5|unique:produtos,codigo',
            'nome' => 'required|string|max:100',
            'descricao' => 'required|string|max:200',
            'valor' => 'required',
            'quantidade' => 'required|integer|min:0'
        ]);

        $valor = str_replace('.', '', $request->valor);
        $valor = str_replace(',', '.', $valor);

        Produto::create([
            'codigo' => $request->codigo,
            'descricao' => $request->descricao,
            'nome' => $request->nome,
            'valor' => $valor,
            'quantidade' => $request->quantidade
        ]);


        return redirect()
            ->route('produtos.index')
            ->with('success','Produto cadastrado');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:5',
                Rule::unique('produtos', 'codigo')->ignore($produto->id),
            ],
            'nome' => 'required|string|max:100',
            'descricao' => 'required|string|max:60',
            'valor' => 'required',
            'quantidade' => 'required|integer|min:0',
        ]);

        $valor = str_replace('.', '', $request->valor);
        $valor = str_replace(',', '.', $valor);

        $produto->update([
            'codigo' => $request->codigo,
            'descricao' => $request->descricao,
            'nome' => $request->nome,
            'valor' => $valor,
            'quantidade' => $request->quantidade
        ]);

        return redirect()->route('produtos.index');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()
            ->route('produtos.index')
            ->with('success', 'Produto desativado com sucesso!');
    }
}