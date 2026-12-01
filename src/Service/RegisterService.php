<?php

namespace App\Service;

use App\DTO\RegisterDTO;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

class RegisterService {
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private EmailService $emailService,
        private VerifyEmailHelperInterface $emailHelper
    ) {

    }
    public function register(RegisterDTO $dto): User
    {
        $existingUser = $this->em
            ->getRepository(User::class)
            ->findOneBy(['email' => $dto->email]);

        if ($existingUser) {
            throw new RuntimeException("An user exist already with this email");
        }

        $user = new User();
        $user->setUserLastName($dto->lastName);
        $user->setUserFirstName($dto->firstName);
        $user->setUserEmail($dto->email);
        $user->setUserPassword($this->hasher->hashPassword($user, $dto->password));
        $user->setUserType(["ROLE_USER"]);
        $user->setIsVerified(false);

        $this->em->persist($user);
        $this->em->flush();

        $this->emailService->envoyerEmailConfirmation($user->getUserEmail(), $this->generateLinkConfirm($user));

        return $user;
    }

    private function generateLinkConfirm(User $user): string {
        $signatureComponents = $this->emailHelper->generateSignature("app_verification_email", (string) $user->getId(), $user->getUserEmail(), ["id" => $user->getId()]);
        return $signatureComponents->getSignedUrl();
    }
}

?>