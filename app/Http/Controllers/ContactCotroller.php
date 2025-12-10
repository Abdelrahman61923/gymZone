<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Trainer;
use Illuminate\Http\Request;

class ContactCotroller extends Controller
{
    public function index()
    {
        $trainers = Trainer::all();
        return view('contact-us.index', compact('trainers'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول لإرسال رسالة.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'nullable|string',
            'trainer_id' => 'required|exists:trainers,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        $request->merge([
            'user_id' => auth()->user()?->id,
        ]);

        Contact::create($request->all());
        return redirect()->route('contact')->with('success', 'تم إرسال الرسالة بنجاح!');
    }
}
