<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class RegisterDTO {
    #[NotBlank(message: "last name must be filled")]
    public ?string $lastName = null;

    #[NotBlank(message: "first name must be filled")]
    public ?string $firstName = null;

    #[NotBlank(message: "email must be filled")]
    #[Email(message: "L'email est invalide")]
    public ?string $email = null;

    #[NotBlank(message: "password must be filled")]
    // #[Length(min: 10)]
    // #[Regex(
        // pattern: "/^(?=.[a-z])(?=.[A-Z])(?=.\d)(?=.[@$!%?&])[A-Za-z\d@$!%?&]{10,}$/",
    //     message: "Le mot de passe doit être minimum de 10 caractères et contenir au moins une majuscule, un chiffre et un caractère spécial"
    // )]
    public ?string $password = null;

    #[NotBlank(message: "Confirm your password")]
    public ?string $confirmPassword = null;

    #[NotBlank(message: "You must accept the conditions")]
    public bool $isConditionsAccepted = false;


    #[Callback]
    public function verifierConfirmationMdp(ExecutionContextInterface $executionContext): void {
        if ($this->password !== $this->confirmPassword) {
            $executionContext->buildViolation("Both password are not the same !")
                ->atPath("confirmPassword")
                ->addViolation();
        }
    }

}

?>