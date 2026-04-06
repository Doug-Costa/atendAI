<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('contact')
            ->where('professional_id', config('app.professional_id', 1))
            ->orderBy('scheduled_at')
            ->get();
            
        return view('dashboard.agenda', compact('appointments'));
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status do agendamento atualizado!');
    }
}
