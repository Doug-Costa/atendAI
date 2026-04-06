<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Painel Principal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-indigo-700 overflow-hidden shadow-lg sm:rounded-lg mb-8">
                <div class="p-8 text-white">
                    <h1 class="text-3xl font-bold mb-2">Bem-vinda de volta! 👋</h1>
                    <p class="text-indigo-100 italic">"Atend-AI: Economizando seu tempo enquanto sua prática floresce."</p>
                </div>
            </div>

            <!-- Quick Stats/Actions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Agenda Card -->
                <div class="bg-white p-6 rounded-lg shadow-md border hover:border-indigo-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.agenda') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-indigo-100 rounded-full text-indigo-600 text-2xl">📅</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Agenda</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Ver Agendamentos</h3>
                    <p class="text-sm text-gray-500 mt-2">Confira quem você atende hoje.</p>
                </div>

                <!-- CRM Card -->
                <div class="bg-white p-6 rounded-lg shadow-md border hover:border-green-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.contacts') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-green-100 rounded-full text-green-600 text-2xl">👥</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Clientes</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Gerenciar Contatos</h3>
                    <p class="text-sm text-gray-500 mt-2">Acesse o histórico e perfil dos seus pacientes.</p>
                </div>

                <!-- AI Config Card -->
                <div class="bg-white p-6 rounded-lg shadow-md border hover:border-purple-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.personality') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-purple-100 rounded-full text-purple-600 text-2xl">🤖</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Configuração IA</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Ajustar Personalidade</h3>
                    <p class="text-sm text-gray-500 mt-2">Mude o tom de voz da assistente.</p>
                </div>

                <!-- Financial Card -->
                <div class="bg-white p-6 rounded-lg shadow-md border hover:border-yellow-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.financial') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-yellow-100 rounded-full text-yellow-600 text-2xl">💰</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Financeiro</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Fluxo de Caixa</h3>
                    <p class="text-sm text-gray-500 mt-2">Veja sua receita prevista e realizada.</p>
                </div>

                 <!-- Profile Card -->
                 <div class="bg-white p-6 rounded-lg shadow-md border hover:border-gray-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.profile') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gray-100 rounded-full text-gray-600 text-2xl">👤</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Perfil</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Editar Perfil</h3>
                    <p class="text-sm text-gray-500 mt-2">Atualize seus serviços e preços.</p>
                </div>

                 <!-- Availability Card -->
                 <div class="bg-white p-6 rounded-lg shadow-md border hover:border-red-300 transition-all cursor-pointer" onclick="window.location='{{ route('dashboard.availability') }}'">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-red-100 rounded-full text-red-600 text-2xl">⏰</div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Horários</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Configurar Slots</h3>
                    <p class="text-sm text-gray-500 mt-2">Defina seus dias e horas de trabalho.</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
