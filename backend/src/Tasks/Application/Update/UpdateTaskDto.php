<?php

namespace Core\Tasks\Application\Update;

readonly class UpdateTaskDto
{
    public function __construct(
        public string $id,
        public string $userid,
        public ?string $title,
        public ?string $content
    ) {}
}
