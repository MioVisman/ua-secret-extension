<?php
/**
 * This file is part of the ForkBB <https://forkbb.org, https://github.com/forkbb>.
 *
 * @copyright (c) Visman <mio.visman@yandex.ru, https://github.com/MioVisman>
 * @license   The MIT License (MIT)
 */

declare(strict_types=1);

namespace MioVisman\UASecretExtension\Listeners;

use ForkBB\Core\Event;
use ForkBB\Core\EventListener;

class Listener1 extends EventListener
{
    protected array $eventList = [
        'Controllers\Primary:check:after' => 'after',
    ];

    protected function after(Event $event): bool
    {
        if (
            ! empty($event->page)
            || $this->c->user->isGuest
            || ! \is_string($file = \realpath(__DIR__ . '/../../data/secrets.php'))
            || ! \is_file($file)
        ) {
            return true;
        }

        $secrets = include $file;

        if (
            isset($secrets[$this->c->user->id])
            && false === \strpos(FORK_UA, $secrets[$this->c->user->id])
        ) {
            $event->page = $this->c->Message->message('No confirm redirect', false, 403, [], true);
        }

        return true;
    }
}
