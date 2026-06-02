<?php

namespace App\Http\Controllers;

use App\Models\equipamentos;
use App\Models\tipos_equipamento;
use Illuminate\Http\Request;

class EquipamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipamentos = equipamentos::with('tipoEquipamento')
            ->orderBy('fabricante')
            ->orderByDesc('created_at')
            ->get();

        return view('equipamentos.index', compact('equipamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos = tipos_equipamento::orderBy('nome')->get();

        return view('equipamentos.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo_equipamento_id' => 'required|exists:tipos_equipamento,id',
            'fabricante' => 'required|string|max:255',
            'processador' => 'required|string|max:255',
            'memoria_ram' => 'required|string|max:255',
            'armazenamento' => 'required|string|max:255',
            'tamanho_tela' => 'required|string|max:255',
            'sistema_operacional' => 'required|string|max:255',
            'tensao' => 'required|string|max:255',
            'cor' => 'required|string|max:255',
            'conectividade' => 'required|string|max:255',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo_alerta' => 'required|integer|min:0',
        ]);

        equipamentos::create($data);

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(equipamentos $equipamentos)
    {
        $equipamentos->load('tipoEquipamento');

        return view('equipamentos.show', compact('equipamentos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(equipamentos $equipamentos)
    {
        $tipos = tipos_equipamento::orderBy('nome')->get();

        return view('equipamentos.edit', compact('equipamentos', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, equipamentos $equipamentos)
    {
        $data = $request->validate([
            'tipo_equipamento_id' => 'required|exists:tipos_equipamento,id',
            'fabricante' => 'required|string|max:255',
            'processador' => 'required|string|max:255',
            'memoria_ram' => 'required|string|max:255',
            'armazenamento' => 'required|string|max:255',
            'tamanho_tela' => 'required|string|max:255',
            'sistema_operacional' => 'required|string|max:255',
            'tensao' => 'required|string|max:255',
            'cor' => 'required|string|max:255',
            'conectividade' => 'required|string|max:255',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo_alerta' => 'required|integer|min:0',
        ]);

        $equipamentos->update($data);

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(equipamentos $equipamentos)
    {
        $equipamentos->delete();

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento removido com sucesso.');
    }
}
