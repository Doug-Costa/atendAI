<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Appointment;
use Illuminate\Support\Facades\Log;

class FinancialService
{
    /**
     * Record a transaction for an appointment or independent payment.
     */
    public function recordTransaction(int $professionalId, int $contactId, ?int $appointmentId, float $amount, string $status = 'pending')
    {
        return Transaction::create([
            'professional_id' => $professionalId,
            'contact_id' => $contactId,
            'appointment_id' => $appointmentId,
            'amount' => $amount,
            'status' => $status,
            'type' => 'income',
        ]);
    }

    /**
     * Mark a transaction as paid.
     */
    public function markAsPaid(int $transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update(['status' => 'paid']);
            
            // If linked to an appointment, update its payment_status
            if ($transaction->appointment_id) {
                $transaction->appointment->update(['payment_status' => 'paid']);
            }
            
            return true;
        }
        return false;
    }

    /**
     * Get revenue summary for a professional and month.
     */
    public function getMonthlyRevenue(int $professionalId, int $month, int $year)
    {
        $paid = Transaction::where('professional_id', $professionalId)
            ->where('status', 'paid')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum('amount');

        $pending = Transaction::where('professional_id', $professionalId)
            ->where('status', 'pending')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum('amount');

        return [
            'paid' => $paid,
            'pending' => $pending,
            'total_forecast' => $paid + $pending,
        ];
    }
}
