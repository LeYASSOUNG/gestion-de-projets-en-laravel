<?php

namespace App\Mail;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable d'Invitation Client.
 *
 * Envoie un e-mail au client contenant son lien d'inscription signé et sécurisé.
 */
class ClientInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    /** Le client invité */
    public Client $client;

    /** Le lien d'inscription sécurisé (URL signée) */
    public string $invitationLink;

    /**
     * Initialise l'instance du mail avec le client et l'URL signée.
     *
     * @param Client $client
     * @param string $invitationLink
     */
    public function __construct(Client $client, string $invitationLink)
    {
        $this->client = $client;
        $this->invitationLink = $invitationLink;
    }

    /**
     * Définit le sujet et l'enveloppe du message.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre accès à l\'Espace Client YA Consulting',
        );
    }

    /**
     * Définit la vue HTML associée à l'e-mail.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.client-invitation',
        );
    }

    /**
     * Pièces jointes éventuelles (aucune par défaut).
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

