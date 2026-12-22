<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        seo()->title('Contact')
            ->description('Une question, un projet ? Écrivez à IMR Digital : nous répondons sous 24 heures ouvrées.');

        return view('pages.contact');
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        $message = ContactMessage::query()->create([
            ...collect($request->validated())->except(['consent', 'website'])->all(),
            'ip_address' => $request->ip(),
        ]);

        Notifier::send(new ContactMessageReceived($message));

        return back()->withFragment('envoi')->with([
            'status' => 'contact-sent',
            'receipt' => [
                'ref' => $message->id,
                'at' => $message->created_at->format('d/m/Y H:i'),
                'lines' => ['Objet' => $message->subject, 'De la part de' => $message->full_name],
            ],
        ]);
    }
}
