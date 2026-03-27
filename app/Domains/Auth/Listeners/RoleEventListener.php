<?php

namespace App\Domains\Auth\Listeners;

use App\Domains\Auth\Events\Role\RoleCreated;
use App\Domains\Auth\Events\Role\RoleDeleted;
use App\Domains\Auth\Events\Role\RoleUpdated;

/**
 * Class RoleEventListener.
 */
class RoleEventListener
{
    public function onCreated($event)
    {
        activity('role')->performedOn($event->role)->withProperties([
            'role' => [
                'type' => $event->role->type,
                'name' => $event->role->name,
            ],
            'permissions' => $event->role->permissions->count() ? $event->role->permissions->pluck('description')->implode(', ') : 'None',
        ])->log(':causer.name created role :subject.name with permissions: :properties.permissions');
    }

    public function onUpdated($event)
    {
        activity('role')->performedOn($event->role)->withProperties([
            'role' => [
                'type' => $event->role->type,
                'name' => $event->role->name,
            ],
            'permissions' => $event->role->permissions->count() ? $event->role->permissions->pluck('description')->implode(', ') : 'None',
        ])->log(':causer.name updated role :subject.name with permissions: :properties.permissions');
    }

    public function onDeleted($event)
    {
        activity('role')->performedOn($event->role)->log(':causer.name deleted role :subject.name');
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            RoleCreated::class,
            [self::class, 'onCreated']
        );

        $events->listen(
            RoleUpdated::class,
            [self::class, 'onUpdated']
        );

        $events->listen(
            RoleDeleted::class,
            [self::class, 'onDeleted']
        );
    }
}
