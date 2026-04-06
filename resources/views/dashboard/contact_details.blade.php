<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes do Cliente: ' . ($contact->name ?? 'WhatsApp User')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Info Card -->
                <div class="md:col-span-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-indigo-700 mb-4">Informações Básicas</h3>
                    <div class="space-y-3 text-sm">
                        <p><span class="font-semibold">Telefone:</span> {{ $contact->phone ?? $contact->wa_jid }}</p>
                        <p><span class="font-semibold">Status:</span> 
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $contact->status == 'ativo' ? 'bg-green-100 text-green-800' : 'bg-gray-100' }}">
                                {{ ucfirst($contact->status) }}
                            </span>
                        </p>
                        <p><span class="font-semibold">Primeiro Contato:</span> {{ $contact->created_at->format('d/m/Y') }}</p>
                        <p><span class="font-semibold">Total de Sessões:</span> {{ $contact->sessions_count }}</p>
                    </div>

                    @if($contact->flags)
                        <div class="mt-6">
                            <h4 class="text-sm font-bold text-red-600 mb-2 uppercase tracking-tight">Flags Detectadas</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($contact->flags as $flag => $val)
                                    @if($val === true)
                                        <span class="px-2 py-1 bg-red-50 text-red-700 border border-red-200 rounded text-xs font-medium">{{ str_replace('_flag', '', $flag) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- History Area -->
                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Histórico de Mensagens</h3>
                    <div class="space-y-4 max-h-[500px] overflow-y-auto p-2 bg-gray-50 rounded-lg">
                        @foreach($contact->conversations->sortBy('created_at') as $msg)
                            <div class="flex {{ $msg->role == 'user' ? 'justify-start' : 'justify-end' }}">
                                <div class="max-w-[80%] rounded-lg px-4 py-2 {{ $msg->role == 'user' ? 'bg-white text-gray-800 border' : 'bg-indigo-600 text-white shadow-md' }}">
                                    <div class="text-[10px] opacity-70 mb-1">{{ $msg->role == 'user' ? 'Cliente' : 'IA Atend-AI' }} - {{ $msg->created_at->format('H:i') }}</div>
                                    <p class="text-sm">{{ $msg->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Appointments Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Agendamentos Deste Cliente</h3>
                @if($contact->appointments->isEmpty())
                    <p class="text-gray-500 italic text-sm">Este cliente ainda não tem nenhum agendamento registrado.</p>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Data</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Duração</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Pagamento</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contact->appointments->sortByDesc('scheduled_at') as $app)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $app->scheduled_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">{{ $app->duration_minutes }} min</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                            {{ $app->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-indigo-50 text-indigo-700' }}">
                                            {{ $app->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $app->payment_status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
