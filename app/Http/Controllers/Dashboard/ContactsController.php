<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::where('professional_id', config('app.professional_id', 1));
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $contacts = $query->withCount('appointments')->orderBy('last_appointment_at', 'desc')->paginate(20);
        
        return view('dashboard.contacts', compact('contacts'));
    }

    public function show($id)
    {
        $contact = Contact::with(['conversations', 'appointments'])->findOrFail($id);
        return view('dashboard.contact_details', compact('contact'));
    }
}
