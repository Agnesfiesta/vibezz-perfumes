<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Imię jest wymagane.',
            'email.required' => 'E-mail jest wymagany.',
            'subject.required' => 'Temat jest wymagany.',
            'message.required' => 'Wiadomość jest wymagana.',
            'message.min' => 'Wiadomość musi mieć minimum 10 znaków.',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Wiadomość została wysłana. Odpowiemy w ciągu 24h.');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function cookies()
    {
        return view('pages.cookies');
    }

    public function returns()
    {
        return view('pages.returns');
    }

    public function delivery()
    {
        return view('pages.delivery');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}
