<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Appointment;
use Illuminate\Support\Facades\Log;

class CRMService
{
    /**
     * Detect red flags for a contact.
     */
    public function detectRedFlags(Contact $contact)
    {
        $flags = $contact->flags ?? [];

        // 1. no_show_flag
        $noShows = $contact->appointments()
            ->where('status', 'no-show')
            ->count();
        if ($noShows >= 2) {
            $flags['no_show_flag'] = true;
            $flags['no_show_count'] = $noShows;
        }

        // 2. only_asks_flag
        $appointments_count = $contact->appointments()->count();
        $conversations_count = $contact->conversations()->where('role', 'user')->count();
        if ($appointments_count === 0 && $conversations_count > 4) {
            $flags['only_asks_flag'] = true;
            $flags['only_asks_count'] = $conversations_count;
        }

        $contact->update(['flags' => $flags]);
        
        return $flags;
    }

    /**
     * Update contact status and sessions count.
     */
    public function updateContactMetrics(Contact $contact)
    {
        $sessionsCount = $contact->appointments()->where('status', 'completed')->count();
        $lastAppointment = $contact->appointments()->where('status', 'completed')->latest('scheduled_at')->first();
        $nextAppointment = $contact->appointments()->where('status', 'scheduled')->where('scheduled_at', '>', now())->orderBy('scheduled_at')->first();

        $contact->update([
            'sessions_count' => $sessionsCount,
            'last_appointment_at' => $lastAppointment ? $lastAppointment->scheduled_at : null,
            'next_appointment_at' => $nextAppointment ? $nextAppointment->scheduled_at : null,
            'status' => $this->calculateStatus($sessionsCount, $lastAppointment),
        ]);
    }

    protected function calculateStatus($sessionsCount, $lastAppointment)
    {
        if ($sessionsCount === 0) return 'novo';
        
        if ($lastAppointment && $lastAppointment->scheduled_at->diffInMonths(now()) > 3) {
            return 'inativo';
        }
        
        return 'ativo';
    }
}
