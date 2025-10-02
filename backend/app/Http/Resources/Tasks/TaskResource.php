<?php

namespace App\Http\Resources\Tasks;

use App\Http\Resources\Users\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'title' => $this->resource['title'],
            'content' => $this->resource['content'],
            'status' => $this->resource['status'],
            'user' => UserResource::make($this->resource['user']),
        ];
    }
}
