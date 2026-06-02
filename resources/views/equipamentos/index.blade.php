<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipamentos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('equipamentos.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-6">
                        ➕ Adicionar Equipamento
                    </a>

                    <table class="min-w-full border-collapse border border-gray-800">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="border border-gray-800 px-4 py-2">Fabricante</th>
                                <th class="border border-gray-800 px-4 py-2">Processador</th>
                                <th class="border border-gray-800 px-4 py-2">RAM</th>
                                <th class="border border-gray-800 px-4 py-2">Estoque</th>
                                <th class="border border-gray-800 px-4 py-2">Editar</th>
                                <th class="border border-gray-800 px-4 py-2">Excluir</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($equipamentos as $equipamento)
                                <tr>
                                    <td class="border border-gray-800 px-4 py-2">
                                        {{ $equipamento->fabricante }}
                                    </td>

                                    <td class="border border-gray-800 px-4 py-2">
                                        {{ $equipamento->processador }}
                                    </td>

                                    <td class="border border-gray-800 px-4 py-2">
                                        {{ $equipamento->memoria_ram }}
                                    </td>

                                    <td class="border border-gray-800 px-4 py-2">
                                        {{ $equipamento->quantidade_estoque }}
                                    </td>

                                    <td class="border border-gray-800 px-4 py-2">
                                        <a href="{{ route('equipamentos.edit', $equipamento) }}"
                                           class="text-blue-600 hover:underline">
                                            Editar
                                        </a>
                                    </td>

                                    <td class="border border-gray-800 px-4 py-2">
                                        <form method="POST"
                                              action="{{ route('equipamentos.destroy', $equipamento) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Tem certeza?')"
                                                    class="text-red-600 hover:underline">
                                                Excluir
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        Nenhum equipamento cadastrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>