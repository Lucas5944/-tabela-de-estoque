<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes do Equipamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">{{ $equipamentos->fabricante }}</h3>
                            <p class="text-sm text-gray-500">{{ $equipamentos->tipoEquipamento->nome ?? 'Tipo não definido' }}</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div><strong>Processador:</strong> {{ $equipamentos->processador }}</div>
                            <div><strong>Memória RAM:</strong> {{ $equipamentos->memoria_ram }}</div>
                            <div><strong>Armazenamento:</strong> {{ $equipamentos->armazenamento }}</div>
                            <div><strong>Tamanho da Tela:</strong> {{ $equipamentos->tamanho_tela }}</div>
                            <div><strong>Sistema Operacional:</strong> {{ $equipamentos->sistema_operacional }}</div>
                            <div><strong>Tensão:</strong> {{ $equipamentos->tensao }}</div>
                            <div><strong>Cor:</strong> {{ $equipamentos->cor }}</div>
                            <div><strong>Conectividade:</strong> {{ $equipamentos->conectividade }}</div>
                            <div><strong>Quantidade em Estoque:</strong> {{ $equipamentos->quantidade_estoque }}</div>
                            <div><strong>Estoque Mínimo:</strong> {{ $equipamentos->estoque_minimo_alerta }}</div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <a href="{{ route('equipamentos.edit', $equipamentos) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700">Editar</a>
                        <form method="POST" action="{{ route('equipamentos.destroy', $equipamentos) }}" onsubmit="return confirm('Deseja realmente excluir este equipamento?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md text-white hover:bg-red-700">Excluir</button>
                        </form>
                        <a href="{{ route('equipamentos.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-200">Voltar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
