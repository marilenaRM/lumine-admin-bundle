<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Twig;

use LumineAdmin\Twig\ImpersonationExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Bundle\SecurityBundle\Security\FirewallConfig;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class ImpersonationExtensionTest extends TestCase
{
    public function testReturnsTheSwitchUserParameterOfTheCurrentFirewall(): void
    {
        $extension = $this->createExtension($this->firewallWithSwitchUser('_impersonate'), withRequest: true);

        self::assertSame('_impersonate', $extension->getSwitchUserParameter());
    }

    public function testReturnsNullWhenTheCurrentFirewallHasNoSwitchUser(): void
    {
        $extension = $this->createExtension(new FirewallConfig('main', 'security.user_checker'), withRequest: true);

        self::assertNull($extension->getSwitchUserParameter());
    }

    public function testReturnsNullWhenNoFirewallMatchesTheCurrentRequest(): void
    {
        $extension = $this->createExtension(null, withRequest: true);

        self::assertNull($extension->getSwitchUserParameter());
    }

    public function testReturnsNullWithoutACurrentRequest(): void
    {
        $extension = $this->createExtension($this->firewallWithSwitchUser('_impersonate'), withRequest: false);

        self::assertNull($extension->getSwitchUserParameter());
    }

    private function createExtension(?FirewallConfig $firewallConfig, bool $withRequest): ImpersonationExtension
    {
        $security = $this->createMock(Security::class);
        $security->method('getFirewallConfig')->willReturn($firewallConfig);

        $requestStack = new RequestStack();

        if ($withRequest) {
            $requestStack->push(new Request());
        }

        return new ImpersonationExtension($security, $requestStack);
    }

    private function firewallWithSwitchUser(string $parameter): FirewallConfig
    {
        return new FirewallConfig('main', 'security.user_checker', switchUser: [
            'provider' => null,
            'parameter' => $parameter,
            'role' => 'ROLE_ALLOWED_TO_SWITCH',
            'target_route' => null,
        ]);
    }
}
