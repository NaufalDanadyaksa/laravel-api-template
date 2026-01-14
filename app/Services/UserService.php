<?php

namespace App\Services;

use App\DTOs\UserData;
use App\Models\User;

class UserService
{
    public function createUser(UserData $data){
        $user = User::create([
            'name' => $data->getName(),
            'email' => $data->getEmail(),
            'password' => $data->getPassword(),
        ]);

        return $user;
    }
}