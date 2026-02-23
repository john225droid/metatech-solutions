<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Nouvelle demande de devis - MetaTech')
                    ->html("
                        <h2>Nouvelle demande reçue</h2>
                        <p><strong>Nom :</strong> {$this->data['name']}</p>
                        <p><strong>Email :</strong> {$this->data['email']}</p>
                        <p><strong>Service :</strong> {$this->data['service']}</p>
                        <p><strong>Message :</strong><br>{$this->data['message']}</p>
                    ");
    }
}