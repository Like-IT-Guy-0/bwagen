<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeadRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactFormData;

    /**
     * Create a new message instance.
     */
    public function __construct($contactFormData)
    {
        $this->contactFormData = $contactFormData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Quote Request ' . 'From ' . ucwords($this->contactFormData['name']) ?? '-')
                    ->view('emails.lead_request')
                    ->with('contactFormData', (object) $this->contactFormData);
    }
}
