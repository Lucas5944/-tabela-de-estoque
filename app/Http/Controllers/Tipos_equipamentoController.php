<?php

namespace App\Http\Controllers;

use App\Models\tipos_equipamento;
use Illuminate\Http\Request;

class Tipos_equipamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipos_equipamentos = tipos_equipamento::orderBy('nome')->get();

        return view('tipos_equipamentos.index', compact('tipos_equipamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tipos_equipamentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255|unique:tipos_equipamento,nome',
        ]);

        tipos_equipamento::create($data);

        return redirect()
            ->route('tipos_equipamentos.index')
            ->with('success', 'Tipo de equipamento criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(tipos_equipamento $tipos_equipamento)
    {
        return view('tipos_equipamentos.show', compact('tipos_equipamento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tipos_equipamento $tipos_equipamento)
    {
        return view('tipos_equipamentos.edit', compact('tipos_equipamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, tipos_equipamento $tipos_equipamento)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255|unique:tipos_equipamento,nome,' . $tipos_equipamento->id,
        ]);

        $tipos_equipamento->update($data);

        return redirect()
            ->route('tipos_equipamentos.index')
            ->with('success', 'Tipo de equipamento atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tipos_equipamento $tipos_equipamento)
    {
        $tipos_equipamento->delete();

        return redirect()
            ->route('tipos_equipamentos.index')
            ->with('success', 'Tipo de equipamento removido com sucesso.');
    }
}