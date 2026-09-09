<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event ini akan dikirim ke Reverb/WebSocket server
 * setiap kali ada pembaruan data (Create, Update, Delete) pada tabel mana pun.
 */
class DataUpdatedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // Nama modul/tabel yang diperbarui (misal: 'ular', 'taksonomi')
    public string $module;

    // Jenis aksi: 'created', 'updated', atau 'deleted'
    public string $action;

    // Data payload yang dikirim ke frontend
    public mixed $data;

    /**
     * Konstruktor Event.
     *
     * @param  string  $module  Nama modul/tabel
     * @param  string  $action  Aksi yang dilakukan
     * @param  mixed  $data  Data terkait
     */
    public function __construct(string $module, string $action, mixed $data = null)
    {
        $this->module = $module;
        $this->action = $action;
        $this->data = $data;
    }

    /**
     * Menentukan channel public tempat data disiarkan.
     */
    public function broadcastOn(): Channel
    {
        return new Channel('snake-encyclopedia-channel');
    }

    /**
     * Menentukan nama event yang didengar oleh JavaScript di frontend.
     */
    public function broadcastAs(): string
    {
        return 'database.updated';
    }
}
