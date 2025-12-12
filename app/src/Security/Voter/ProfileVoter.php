<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

final class ProfileVoter extends Voter
{
    public const EDIT = 'PROFILE_EDIT';
    public const VIEW = 'PROFILE_VIEW';

    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::EDIT, self::VIEW])
            && $subject instanceof User;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        if (!$currentUser instanceof UserInterface) {
            return false;
        }

        /** @var User $subject */
        return match ($attribute) {
            self::EDIT => $this->canEdit($subject, $currentUser),
            self::VIEW => $this->canView($subject, $currentUser),
            default => false,
        };
    }

    private function canEdit(User $user, UserInterface $currentUser): bool
    {
        // Seul l'utilisateur peut éditer son propre profil
        return $user->getId() === $currentUser->getId();
    }

    private function canView(User $user, UserInterface $currentUser): bool
    {
        // Tout le monde peut voir un profil (ou seulement l'utilisateur, selon tes besoins)
        return true;
    
    }
}
