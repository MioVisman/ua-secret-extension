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

    /**
     * версия 1.1.0
     * Добавлены логические И (&&) и ИЛИ (||). Для одного пользователя можно использовать только && или только ||.
     * Ниже примеры:
     *   1. Для пользователя с id = 3 в User-Agent браузера далжно быть одновременно две подстроки: "SECRET 1" и "secret 2"
     *   2. Для пользователя с id = 4 в User-Agent браузера далжна быть либо подстрока "SECRET3", либо подстрока "Secret4".
     *
     * v 1.1.0
     * Logical AND (&&) and OR (||) operators have been added. For a single user, you may use either && or ||, but not both.
     * Below are some examples:
     *   1. For the user with id = 3, the browser's User-Agent string must contain both "SECRET 1" and "secret 2".
     *   2. For the user with id = 4, the browser's User-Agent string must contain either the substring "SECRET3" or the substring "Secret4".
     */

//  3 => 'SECRET 1&&secret 2',
//  4 => 'SECRET3||Secret4',
];
