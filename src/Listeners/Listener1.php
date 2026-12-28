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
use RuntimeException;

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
        $id      = $this->c->user->id;

        if (isset($secrets[$id])) {
            $raw = $secrets[$id];
            $and = false !== \strpos($raw, '&&');
            $or  = false !== \strpos($raw, '||');

            if ($and && $or) {
                throw new RuntimeException("The secret for user number {$id} contains both && and || as delimiters.");
            }

            $rules = \array_filter(\explode($and ? '&&' : '||', $raw)); // элементов содержащих пустые строки или строки состоящие из одного символа 0 тут не будет
            $ok    = $and;

            foreach ($rules as $rule) {
                $result = false !== \strpos(FORK_UA, $rule);

                if ($and && ! $result) {
                    $ok = false;

                    break;

                } elseif ($result && ! $and) {
                    $ok = true;

                    break;
                }
            }

            if (false === $ok) {
                $event->page = $this->c->Message->message('No confirm redirect', false, 403, [], true);
            }
        }

        return true;
    }
}
