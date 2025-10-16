<?php

namespace App\Services\User;

use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class UserListService.
 */
class UserListService
{
    use HasBasicCrud, HasHttpResponse;

    protected $event;

    protected $class;

    protected $session;

    public function __construct(Event $event, Classes $class, Session $session)
    {
        $this->event = $event;

        $this->class = $class;

        $this->session = $session;
    }

    public function getMyClasses(string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $classes = $this->class->where('event_id', $event->id)->get();

        return $classes->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getMySessions(string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $sessions = $this->session->where('event_id', $event->id)->get();

        return $sessions->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }
}
