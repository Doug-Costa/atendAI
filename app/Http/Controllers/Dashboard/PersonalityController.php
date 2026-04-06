<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Professional;
use Illuminate\Http\Request;

class PersonalityController extends Controller
{
    public function edit()
    {
        $professional = Professional::findOrFail(config('app.professional_id', 1));
        return view('dashboard.personality', compact('professional'));
    }

    public function update(Request $request)
    {
        $professional = Professional::findOrFail(config('app.professional_id', 1));
        
        $request->validate([
            'ai_personality' => 'required|in:acolhedora,profissional,descontraída',
        ]);

        $professional->update([
            'ai_personality' => $request->ai_personality,
        ]);

        return redirect()->back()->with('success', 'Personalidade da IA atualizada!');
    }
}
