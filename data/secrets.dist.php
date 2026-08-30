<?php
/**
 * This file is part of the ForkBB <https://forkbb.org, https://github.com/forkbb>.
 *
 * @copyright (c) Visman <mio.visman@yandex.ru, https://github.com/MioVisman>
 * @license   The MIT License (MIT)
 */

declare(strict_types=1);

/**
 * переименуйте этот файл в secrets.php и затем вносите изменения в массив
 *
 * rename this file to secrets.php and then make changes to the array
 */

return [
    /**
     * в качестве ключа указывайте id админа (или любого другого пользователя)
     * в качестве значения указывайте секрет (подстрока), который должен быть добавлен в юзер агент браузера, чтобы админ (пользователь) мог попасть на форум
     *
     * key is the admin (user) ID
     * value is the secret (string) to be passed in the User-Agent HTTP header
     */

//  1 => 'SUPER SECRET SUBSTRING',
//  2 => 'other secret substring for user id = 2',
];
