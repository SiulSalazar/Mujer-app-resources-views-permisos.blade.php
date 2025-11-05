<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\PremiosReci;
use App\Models\userReciclaje;
class PremioCanjeado extends Mailable
{
    // use Queueable, SerializesModels; // Verifica si es necesario utilizar estas traits

    public $usuario;
    public $premio;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(UserReciclaje $usuario, PremiosReci $premio)
    {
        $this->usuario = $usuario;
        $this->premio = $premio;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('soporte.apps@gadmriobamba.gob.ec', 'App GAD Riobamba')
            ->subject('Has canjeado un premio en nuestro programa de premios')
            ->view('emails.emailpremios');
    }
}