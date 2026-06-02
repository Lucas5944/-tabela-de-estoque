<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes do Tipo de Equipamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $tipos_equipamento->nome }}</h3>
                        <p class="mt-2 text-sm text-gray-600">Criado em {{ $tipos_equipamento->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('tipos_equipamentos.edit', $tipos_equipamento) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700">Editar</a>
                        <a href="{{ route('tipos_equipamentos.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-200">Voltar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
