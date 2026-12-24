<?php
declare(strict_types=1);


namespace App\Controller;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Manager\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

#[AsController]
class UserCreateAction extends AbstractController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
    ) {
    }

    public function __invoke(#[MapRequestPayload] User $data): JsonResponse
    {
        $user = $this->userFactory->create(
            $data->getEmail(),
            $data->getPassword(),
            $data->getFullName(),
            $data->getSurname(),
            $data->getAge()
        );

        $this->userManager->save($user);

        return $this->json($user, 201, [], ['groups' => ['user:read']]);
    }
}

