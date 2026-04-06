<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Personalidade da IA') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('dashboard.personality.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <span class="block text-sm font-medium text-gray-800 mb-4">Escolha o tom de voz da sua assistente:</span>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Acolhedora -->
                                <label class="relative block cursor-pointer rounded-lg border bg-white px-6 py-4 shadow-sm focus:outline-none sm:flex sm:justify-between hover:border-indigo-500">
                                    <input type="radio" name="ai_personality" value="acolhedora" class="sr-only" {{ $professional->ai_personality == 'acolhedora' ? 'checked' : '' }}>
                                    <span class="flex items-center">
                                        <span class="flex flex-col text-sm">
                                            <span class="font-medium text-gray-900">💖 Acolhedora</span>
                                            <span class="text-gray-500">Empática, gentil e acolhedora. Ideal para saúde e terapias.</span>
                                        </span>
                                    </span>
                                </label>
                                <!-- Profissional -->
                                <label class="relative block cursor-pointer rounded-lg border bg-white px-6 py-4 shadow-sm focus:outline-none sm:flex sm:justify-between hover:border-indigo-500">
                                    <input type="radio" name="ai_personality" value="profissional" class="sr-only" {{ $professional->ai_personality == 'profissional' ? 'checked' : '' }}>
                                    <span class="flex items-center">
                                        <span class="flex flex-col text-sm">
                                            <span class="font-medium text-gray-900">👔 Profissional</span>
                                            <span class="text-gray-500">Direta, eficiente e formal. Ideal para advocacia e consultoria.</span>
                                        </span>
                                    </span>
                                </label>
                                <!-- Descontraída -->
                                <label class="relative block cursor-pointer rounded-lg border bg-white px-6 py-4 shadow-sm focus:outline-none sm:flex sm:justify-between hover:border-indigo-500">
                                    <input type="radio" name="ai_personality" value="descontraída" class="sr-only" {{ $professional->ai_personality == 'descontraída' ? 'checked' : '' }}>
                                    <span class="flex items-center">
                                        <span class="flex flex-col text-sm">
                                            <span class="font-medium text-gray-900">✨ Descontraída</span>
                                            <span class="text-gray-500">Leve, amigável e com emojis. Ideal para estética e coaches.</span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Salvar Personalidade</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
