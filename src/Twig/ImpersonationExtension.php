<?php

declare(strict_types=1);

namespace LumineAdmin\Twig;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ImpersonationExtension extends AbstractExtension
{
    public function __construct(
        private readonly Security $security,
        private readonly RequestStack $requestStack,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('lumine_switch_user_parameter', [$this, 'getSwitchUserParameter']),
        ];
    }

    public function getSwitchUserParameter(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();

        if ($request === null) {
            return null;
        }

        return $this->security->getFirewallConfig($request)?->getSwitchUser()['parameter'] ?? null;
    }
}
