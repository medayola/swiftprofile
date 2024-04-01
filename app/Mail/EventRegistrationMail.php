<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events;

class EventRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $event_id, $type)
    {
        $this->name = $name;
        $this->event_id = $event_id;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $event = Events::find($this->event_id);

        return $this->from('hello@swiftprofile.com', 'SwiftProfile')->subject('Swiftprofile Event Registration Mail: ' . $event->title)->markdown('eventregistrationmail')->with(['name' => $this->name, 'event' => $event, 'type' => $this->type]);
    }
}