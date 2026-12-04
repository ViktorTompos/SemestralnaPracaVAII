<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 * overuje uzivatela podla mena a hashovaneho hesla
 */
class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        //Najdeme uzivaltea
        $user = User::getAll('username = ?', [$username]);

        if(count($user) === 0) {
            return null;
        }
        $user = $user[0];

        //Overnie hesla
        if(password_verify($password, $user->getPasswordHash())) {
            return $user;
        }

        return null;
    }
}