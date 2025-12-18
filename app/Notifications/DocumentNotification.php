<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DocumentNotification extends Notification
{
    use Queueable;

    protected $document;
    protected $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(Document $document, string $action)
    {
        $this->document = $document;
        $this->action = $action; // 'created' or 'updated'
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        $actionText = $this->action === 'created' ? 'creó' : 'actualizó';

        return [
            'document_id' => $this->document->id,
            'document_title' => $this->document->title,
            'document_cud' => $this->document->cud,
            'action' => $this->action,
            'message' => "{$this->document->user->name} {$actionText} el documento \"{$this->document->title}\"",
            'container' => $this->document->container->area ?? 'Sin área',
            'type' => $this->document->type->name ?? 'Sin tipo',
            'url' => route('containers.show', $this->document->container_id),
        ];
    }
}
