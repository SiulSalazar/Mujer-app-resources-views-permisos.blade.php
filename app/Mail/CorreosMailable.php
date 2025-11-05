<?php

namespace App\Mail;


use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class CorreosMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $codigoTemporal;
    public $nombre;
    public $correo; // Agregado el campo $correo

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($codigoTemporal, $nombre, $correo)
    {
        $this->codigoTemporal = $codigoTemporal;
        $this->nombre = $nombre;
        $this->correo = $correo; // Asignar el valor del parámetro $correo
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('soporte.apps@gadmriobamba.gob.ec', 'App GAD Riobamba')
            ->subject('Gobierno Autonomo Descentralizado de la Municipalidad de Riobamba')
            ->view('emails.emailregistro')
            ->with([
                'codigoTemporal' => $this->codigoTemporal,
                'nombre' => $this->nombre,
                'correo' => $this->correo, // Pasar el valor de $correo a la vista
            ]);
    }
}
