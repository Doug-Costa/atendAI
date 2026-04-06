<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Clientes (CRM)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row justify-between mb-6 gap-4">
                        <div class="flex gap-2">
                            <a href="{{ route('dashboard.contacts') }}" class="px-3 py-1 text-sm bg-indigo-50 text-indigo-700 rounded-full border border-indigo-200">Todos</a>
                            <a href="{{ route('dashboard.contacts', ['status' => 'novo']) }}" class="px-3 py-1 text-sm bg-yellow-50 text-yellow-700 rounded-full border border-yellow-200">Novos</a>
                            <a href="{{ route('dashboard.contacts', ['status' => 'ativo']) }}" class="px-3 py-1 text-sm bg-green-50 text-green-700 rounded-full border border-green-200">Ativos</a>
                        </div>
                    </div>

                    @if($contacts->isEmpty())
                        <p class="text-center py-12 text-gray-500">Ainda não recebemos nenhum contato.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sessões</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Último Agendamento</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flags</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($contacts as $contact)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $contact->name ?? 'WhatsApp User' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $contact->phone ?? $contact->wa_jid }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $contact->status == 'ativo' ? 'bg-green-100 text-green-800' : ($contact->status == 'novo' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                                    {{ ucfirst($contact->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                                {{ $contact->appointments_count }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $contact->last_appointment_at ? $contact->last_appointment_at->format('d/m/Y') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($contact->flags)
                                                    @foreach($contact->flags as $flag => $val)
                                                        @if($val === true)
                                                            <span class="inline-block px-1 bg-red-100 text-red-600 rounded text-[10px] uppercase font-bold" title="{{ $flag }}">{{ str_replace('_flag', '', $flag) }}</span>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('dashboard.contacts.show', $contact->id) }}" class="text-indigo-600 hover:text-indigo-900">Ver Detalhes</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $contacts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
