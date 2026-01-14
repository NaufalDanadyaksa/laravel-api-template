<?php

namespace App\DTOs;

class UserData{
    /**
     * Sample data
     */
    private ?string $name;
    private ?string $email;
     private ?string $password;

    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->password = $data['password'] ?? null;
    }

    /**
     * Get the value of phone
     */

    public function getName(): ?string
    {
        return $this->name;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getPassword(): ?string
    {
        return $this->password;
    }

}