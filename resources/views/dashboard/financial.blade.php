<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Financeiro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Realizado -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Receita Realizada ({{ $month }}/{{ $year }})</div>
                    <div class="text-2xl font-bold text-green-600">R$ {{ number_format($summary['paid'], 2, ',', '.') }}</div>
                </div>
                <!-- Pendente -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Receita Pendente</div>
                    <div class="text-2xl font-bold text-blue-600">R$ {{ number_format($summary['pending'], 2, ',', '.') }}</div>
                </div>
                <!-- Previsto -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Previsão Total do Mês</div>
                    <div class="text-2xl font-bold text-indigo-600">R$ {{ number_format($summary['total_forecast'], 2, ',', '.') }}</div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Transações Recentes</h3>
                @if($transactions->isEmpty())
                    <p class="text-center py-12 text-gray-500 italic">Nenhuma transação registrada neste período.</p>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Data</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Cliente</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Valor</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Tipo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">{{ $tx->contact->name ?? 'WhatsApp User' }}</td>
                                    <td class="px-4 py-3 font-semibold text-gray-900">R$ {{ number_format($tx->amount, 2, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                            {{ $tx->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                            {{ $tx->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ ucfirst($tx->type) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
