<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Class User
 * Tabulka users s pouzivatelmi
 */

class User extends Model implements IIdentity {
    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $password_hash = null;
    protected ?string $role = null;

    public function getId(): ?int {
        return $this->id;
    }

    public function getUsername(): ?string {
        return $this->username;
    }
    public function setUsername(string $username): void {
        $this->username = $username;
    }

    public function getPasswordHash(): ?string {
        return $this->password_hash;
    }

    public function setPasswordHash(string $password_hash): void {
        $this->password_hash = $password_hash;
    }

    public function getRole(): ?string {
        return $this->role;
    }

    public function setRole(string $role): void {
        $this->role = $role;
    }

    public function getName(): string {
        return $this->username;
    }

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }
}