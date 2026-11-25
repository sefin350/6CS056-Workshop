<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_code' => $this->course_code,
            'name' => $this->name,
            'description' => $this->description,
            'duration' => $this->duration,
            'fee' => $this->fee,
            'difficulty' => $this->difficulty,
            'active' => $this->active,
        ];
    }
}
