<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Support\Facades\Cookie;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('id','desc')->get();
        $ultimaCategoria = $request->cookie('ultima_categoria');
        return view('categorias.index', compact('categorias','ultimaCategoria'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $categoria = Categoria::create([
            'nome' => $request->nome,
        ]);

        // salvar cookie com nome da categoria por 30 dias (minutos: 60*24*30)
        Cookie::queue('ultima_categoria', $categoria->nome, 60*24*30);

        return redirect()->route('categorias.index')->with('success', 'Categoria criada com sucesso!');
    }

    public function show($id)
    {
        $categoria = Categoria::findOrFail($id);

        // salvar também em sessão (exemplo de uso de session)
        session()->put('ultima_categoria_id', $categoria->id);

        return view('categorias.show', compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update(['nome' => $request->nome]);

        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada!');
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        // opcional: prevenir exclusão se existir produto vinculado
        if ($categoria->produtos()->count() > 0) {
            return redirect()->route('categorias.index')->with('error', 'Não é possível excluir: existem produtos vinculados.');
        }

        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoria excluída!');
    }
}
