<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserApiController extends BaseApiController
{
    public function __construct(protected UserService $service){}

    public function createUser(UserRequest $data):JsonResponse{ 

        return $this->success($this->service->createUser($data->getDto()));
    }

        public function show(?int $id = null): JsonResponse
    {
        if ($id) {
            return $this->resource(
                UserResource::make(User::findOrFail($id))
            );
        }
        return $this->resource(
            UserResource::collection(User::get())
        );
    }

}
