<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class UserManager
{
    public function __construct(
        private EntityManagerInterface $doctrineManager
    ) {
    }

    public function save(User $user, bool $flush = true): void
    {
        $this->doctrineManager->persist($user);

        if ($flush) {
            $this->doctrineManager->flush();
        }
    }

    public function remove(User $user, bool $flush = true): void
    {
        $this->doctrineManager->remove($user);

        if ($flush) {
            $this->doctrineManager->flush();
        }
    }
}
