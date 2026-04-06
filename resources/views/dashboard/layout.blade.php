<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $header ?? 'Atend-AI Dashboard' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Sidebar -->
                <aside class="w-full md:w-64 space-y-2">
                    <nav class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-2">
                        <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.profile') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">👤</span> Perfil da Profissional
                            </div>
                        </a>
                        <a href="{{ route('dashboard.personality') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.personality') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">🤖</span> Personalidade da IA
                            </div>
                        </a>
                        <a href="{{ route('dashboard.agenda') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.agenda') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">📅</span> Agenda de Hoje
                            </div>
                        </a>
                        <a href="{{ route('dashboard.availability') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.availability') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">⏰</span> Configurar Horários
                            </div>
                        </a>
                        <a href="{{ route('dashboard.contacts') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.contacts*') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">👥</span> Clientes (CRM)
                            </div>
                        </a>
                        <a href="{{ route('dashboard.financial') }}" class="block px-4 py-2 rounded-md {{ request()->routeIs('dashboard.financial') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50' }}">
                            <div class="flex items-center">
                                <span class="mr-2">💰</span> Financeiro
                            </div>
                        </a>
                    </nav>
                </aside>

                <!-- Content Area -->
                <main class="flex-1">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
