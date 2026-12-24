<?php
declare(strict_types=1);
namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function create(
        string $email,
        string $password,
        string $fullName,
        string $surname,
        int $age
    ): User {
        $user = new User();
        $user->setEmail($email);
        $user->setFullName($fullName);
        $user->setSurname($surname);
        $user->setAge($age);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        return $user;
    }
}
