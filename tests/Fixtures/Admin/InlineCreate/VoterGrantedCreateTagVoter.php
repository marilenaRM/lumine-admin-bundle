<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\InlineCreate;

use LumineAdmin\Security\AdminAuthorizationSubject;
use LumineAdmin\Security\AdminPermission;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * BKL-395: grants LUMINE_ADMIN_CREATE on VoterGrantedCreateTagResource whatever its canCreate() returns, like an
 * application voter overriding the bundle's fallback voter. It runs before that fallback and decides alone.
 */
final class VoterGrantedCreateTagVoter extends Voter
{
    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === AdminPermission::Create->value
            && $subject instanceof AdminAuthorizationSubject
            && $subject->resource instanceof VoterGrantedCreateTagResource;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return true;
    }
}
