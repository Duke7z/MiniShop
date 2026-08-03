<?php

declare(strict_types=1);

namespace App\Model;

use Nette\Database\Explorer;
use Nette\Security\SimpleIdentity;
use Nette\Security\Authenticator as NetteAuthenticator;
use Nette\Security\Passwords;
use Nette\Security\AuthenticationException;
use Nette\Security\IIdentity;

final class Authenticator implements NetteAuthenticator
{
    public function __construct(
        private Explorer $database,
        private Passwords $passwords,
    ) {
    }

    public function authenticate(string $username, string $password): IIdentity
    {
        $user = $this->database->table('users')
            ->where('username', $username)
            ->fetch();

        if (!$user) {
            throw new AuthenticationException('User not found', self::IDENTITY_NOT_FOUND);
        }

        if (!$this->passwords->verify($password, $user->password_hash)) {
            throw new AuthenticationException('Invalid password', self::INVALID_CREDENTIAL);
        }

        return new SimpleIdentity(
            $user->id,
            $user->role,
            ['username' => $user->username]
        );
    }
}
