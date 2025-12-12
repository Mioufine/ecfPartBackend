<?php

namespace App\Security\Voter;

use App\Entity\Car;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class CarVoter extends Voter
{
    public const VIEW = 'CAR_VIEW';
    public const DELETE = 'CAR_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (!in_array($attribute, [self::DELETE, self::VIEW])) {
            return false;
        }

        if (!$subject instanceof Car) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }
        $car = $subject;

        return match($attribute) {
            self::VIEW => $this->canView($car, $user),
            self::DELETE => $this->canDelete($car, $user),
            default => false,
        };
    }
    private function canView(Car $car, User $user): bool
    {
        return $car->getUser() === $user;
    }

    private function canDelete(Car $car, User $user): bool
    {
        return $car->getUser() !== null && $car->getUser()->getId() === $user->getId();
    }
}
