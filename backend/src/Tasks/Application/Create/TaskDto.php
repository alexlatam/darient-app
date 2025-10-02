<?php

namespace Core\Tasks\Application\Create;

readonly class TaskDto
{
    public function __construct(
        public string $id,
        public string $userid,
        public string $username,
        public string $userlastname,
        public string $useremail,
        public string $title,
        public string $content,
        public ?int $isCompleted
    ) {}
}
