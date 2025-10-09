<?php

namespace App\Http\Controllers;
use App\Mail\ContactMessageReceived;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email',
            'tel'         => 'nullable|string|max:20',
            'description' => 'required|string|max:1000',
        ]);

        Contact::create($request->only('name', 'email', 'tel' , 'description'));

        return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح!');
    }
}
