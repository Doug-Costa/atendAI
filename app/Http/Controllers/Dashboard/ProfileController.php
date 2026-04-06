<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Professional;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $professional = Professional::firstOrCreate(['id' => config('app.professional_id', 1)], [
            'name' => 'Profissional',
            'specialty' => 'Especialidade',
        ]);
        
        return view('dashboard.profile', compact('professional'));
    }

    public function update(Request $request)
    {
        $professional = Professional::findOrFail(config('app.professional_id', 1));
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'services_offered' => 'nullable|string',
            'services_not_offered' => 'nullable|string',
            'pricing_info' => 'nullable|string',
            'location_info' => 'nullable|string',
        ]);

        $professional->update($data);

        return redirect()->back()->with('success', 'Perfil atualizado com sucesso!');
    }
}
