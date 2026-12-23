<?php
 
namespace App\Mail;
 
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
 
class UserRedisteredEmail extends Mailable
{
    use Queueable, SerializesModels;
     
    /**
     * The data object instance.
     *
     * @var Demo
     */
    public $data;
 
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }
 
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('no-reply@'.strtolower(str_replace('https://', '', env('APP_URL'))))
            ->subject(__('a.register_on') . ' ' . env('APP_NAME'))
            ->view('mails.registermail');
    }
}