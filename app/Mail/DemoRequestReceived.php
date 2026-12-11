<?php

namespace App\Mail;

use App\Models\DemoRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DemoRequestReceived extends Mailable
{
    public function __construct(public DemoRequest $demo) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->demo->email, $this->demo->full_name)],
            subject: 'Nouvelle demande de démo'.($this->demo->product ? ' — '.$this->demo->product->name : '').' : '.$this->demo->company,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.demo-request');
    }
}
