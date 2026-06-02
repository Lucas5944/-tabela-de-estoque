<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Equipamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('equipamentos.update', $equipamentos) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-6 lg:grid-cols-2">
                            <div>
                                <label for="tipo_equipamento_id" class="block text-sm font-medium text-gray-700">Tipo de Equipamento</label>
                                <select id="tipo_equipamento_id" name="tipo_equipamento_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Selecione um tipo</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}" {{ old('tipo_equipamento_id', $equipamentos->tipo_equipamento_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->nome }}</option>
                                    @endforeach
                                </select>
                                @error('tipo_equipamento_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="fabricante" class="block text-sm font-medium text-gray-700">Fabricante</label>
                                <input id="fabricante" name="fabricante" type="text" value="{{ old('fabricante', $equipamentos->fabricante) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('fabricante')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="processador" class="block text-sm font-medium text-gray-700">Processador</label>
                                <input id="processador" name="processador" type="text" value="{{ old('processador', $equipamentos->processador) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('processador')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="memoria_ram" class="block text-sm font-medium text-gray-700">Memória RAM</label>
                                <input id="memoria_ram" name="memoria_ram" type="text" value="{{ old('memoria_ram', $equipamentos->memoria_ram) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('memoria_ram')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="armazenamento" class="block text-sm font-medium text-gray-700">Armazenamento</label>
                                <input id="armazenamento" name="armazenamento" type="text" value="{{ old('armazenamento', $equipamentos->armazenamento) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('armazenamento')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tamanho_tela" class="block text-sm font-medium text-gray-700">Tamanho da Tela</label>
                                <input id="tamanho_tela" name="tamanho_tela" type="text" value="{{ old('tamanho_tela', $equipamentos->tamanho_tela) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('tamanho_tela')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sistema_operacional" class="block text-sm font-medium text-gray-700">Sistema Operacional</label>
                                <input id="sistema_operacional" name="sistema_operacional" type="text" value="{{ old('sistema_operacional', $equipamentos->sistema_operacional) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('sistema_operacional')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tensao" class="block text-sm font-medium text-gray-700">Tensão</label>
                                <input id="tensao" name="tensao" type="text" value="{{ old('tensao', $equipamentos->tensao) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('tensao')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="cor" class="block text-sm font-medium text-gray-700">Cor</label>
                                <input id="cor" name="cor" type="text" value="{{ old('cor', $equipamentos->cor) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('cor')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="conectividade" class="block text-sm font-medium text-gray-700">Conectividade</label>
                                <input id="conectividade" name="conectividade" type="text" value="{{ old('conectividade', $equipamentos->conectividade) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('conectividade')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="quantidade_estoque" class="block text-sm font-medium text-gray-700">Quantidade em Estoque</label>
                                <input id="quantidade_estoque" name="quantidade_estoque" type="number" min="0" value="{{ old('quantidade_estoque', $equipamentos->quantidade_estoque) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('quantidade_estoque')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="estoque_minimo_alerta" class="block text-sm font-medium text-gray-700">Estoque Mínimo para Alerta</label>
                                <input id="estoque_minimo_alerta" name="estoque_minimo_alerta" type="number" min="0" value="{{ old('estoque_minimo_alerta', $equipamentos->estoque_minimo_alerta) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('estoque_minimo_alerta')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between">
                            <a href="{{ route('equipamentos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Voltar</a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
