<?php

namespace App\Auth;

use Framework\Core\IIdentity;

class UserIdentity implements IIdentity
{
    public function __construct(
        public int $id,
        public string $name,
        public string $role
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
