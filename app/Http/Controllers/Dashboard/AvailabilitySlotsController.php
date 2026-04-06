<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AvailabilitySlot;
use Illuminate\Support\Facades\Auth;

class AvailabilitySlotsController extends Controller
{
    public function index()
    {
        $slots = AvailabilitySlot::where('professional_id', config('app.professional_id', 1))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
            
        return view('dashboard.availability', compact('slots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        AvailabilitySlot::create([
            'professional_id' => config('app.professional_id', 1),
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => true,
        ]);

        return redirect()->back()->with('success', 'Horário adicionado com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $slot = AvailabilitySlot::findOrFail($id);
        $slot->update($request->only(['is_available', 'start_time', 'end_time']));
        return redirect()->back()->with('success', 'Horário atualizado!');
    }

    public function destroy($id)
    {
        $slot = AvailabilitySlot::findOrFail($id);
        $slot->delete();
        return redirect()->back()->with('success', 'Horário removido!');
    }
}
