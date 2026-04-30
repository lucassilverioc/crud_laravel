<?php
 
namespace App\Http\Controllers;
 
use App\Models\Contato;
use Illuminate\Http\Request;
 
class ContatoController extends Controller
{
    // READ — Lista todos os contatos
    public function index()
    {
        $contatos = Contato::orderBy('nome')->get();
        return view('contatos.index', compact('contatos'));
    }
 
    // CREATE — Mostra o formulário de criação
    public function create()
    {
        return view('contatos.create');
    }
 
    // STORE — Valida e salva o novo contato
    public function store(Request $request)
    {
        $request->validate([
            'nome'     => 'required|min:2|max:255',
            'email'    => 'required|email|unique:contatos',
            'telefone' => 'nullable|max:20',
        ]);
 
        Contato::create($request->all());
 
        return redirect()->route('contatos.index')
                       ->with('sucesso', 'Contato criado com sucesso!');
    }
 
    // EDIT — Mostra o formulário de edição
    public function edit(Contato $contato)
    {
        return view('contatos.edit', compact('contato'));
    }
 
    // UPDATE — Valida e atualiza os dados
    public function update(Request $request, Contato $contato)
    {
        $request->validate([
            'nome'     => 'required|min:2|max:255',
            'email'    => 'required|email|unique:contatos,email,' . $contato->id,
            'telefone' => 'nullable|max:20',
        ]);
 
        $contato->update($request->all());
 
        return redirect()->route('contatos.index')
                       ->with('sucesso', 'Contato atualizado!');
    }
 
    // DESTROY — Remove o contato
    public function destroy(Contato $contato)
    {
        $contato->delete();
 
        return redirect()->route('contatos.index')
                       ->with('sucesso', 'Contato excluído!');
    }
}