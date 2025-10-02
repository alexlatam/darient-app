<?php

namespace Core\Tasks\Application\Update;

class UpdateTaskDto
{
    public function __construct(
        public readonly string $id,
        public readonly string $userid,
        public readonly string $title,
        public readonly string $content
    ) {}
}
