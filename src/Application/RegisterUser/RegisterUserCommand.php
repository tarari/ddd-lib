<?php
namespace Application\RegisterUser;

final class RegisterUserCommand
{
    public function __construct(
        public readonly string $userId
    ) {}
}
