<?php

namespace App\Services;

use App\Models\Professional;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AgendaService
{
    /**
     * Get available slots for the next X days.
     */
    public function getAvailableSlots(Professional $professional, int $daysAhead = 7)
    {
        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays($daysAhead);

        // 1. Get base availability for the professional
        $baseAvailability = $professional->availabilitySlots()->where('is_available', true)->get();

        // 2. Get existing appointments in that range
        $existingAppointments = $professional->appointments()
            ->whereBetween('scheduled_at', [$startDate, $endDate])
            ->whereIn('status', ['scheduled', 'completed'])
            ->get();

        $availableSlots = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dayOfWeek = $date->dayOfWeek; // Carbon: 0 (Sun) to 6 (Sat)
            
            $daySlots = $baseAvailability->where('day_of_week', $dayOfWeek);

            foreach ($daySlots as $slot) {
                $slotStart = $date->copy()->setTimeFromTimeString($slot->start_time);
                $slotEnd = $date->copy()->setTimeFromTimeString($slot->end_time);

                // Check if this slot was in the past
                if ($slotStart->isPast()) {
                    continue;
                }

                // Check for overlaps with existing appointments
                $isOccupied = $existingAppointments->filter(function ($appointment) use ($slotStart) {
                    return $appointment->scheduled_at->equalTo($slotStart);
                })->isNotEmpty();

                if (!$isOccupied) {
                    $availableSlots[] = [
                        'date' => $date->format('Y-m-d'),
                        'day_name' => $date->translatedFormat('l'),
                        'start_time' => $slot->start_time,
                        'end_time' => $slot->end_time,
                        'formatted' => $date->translatedFormat('d/m (l)') . " às " . substr($slot->start_time, 0, 5)
                    ];
                }
            }
        }

        return $availableSlots;
    }

    /**
     * Format slots for AI prompt.
     */
    public function formatSlotsForPrompt(array $slots)
    {
        if (empty($slots)) {
            return "No momento não temos horários disponíveis para os próximos dias.";
        }

        $text = "Horários disponíveis para agendamento:\n";
        foreach (array_slice($slots, 0, 10) as $slot) {
            $text .= "- {$slot['formatted']}\n";
        }
        $text .= "\nPor favor, escolha um horário ou sugira outro dia.";

        return $text;
    }

    /**
     * Book a slot.
     */
    public function bookSlot(int $professionalId, int $contactId, string $scheduledAt)
    {
        return Appointment::create([
            'professional_id' => $professionalId,
            'contact_id' => $contactId,
            'scheduled_at' => $scheduledAt,
            'status' => 'scheduled',
            'duration_minutes' => 60, // Default
        ]);
    }

    /**
     * Cancel an appointment.
     */
    public function cancelSlot(int $appointmentId)
    {
        $appointment = Appointment::find($appointmentId);
        if ($appointment) {
            $appointment->update(['status' => 'cancelled']);
            return true;
        }
        return false;
    }
}
