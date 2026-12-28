<?php

use App\Filters\Admin;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

/**
 * @internal
 */
final class AdminFilterTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::session()->destroy();
    }

    public function testRedirectsToLoginWhenNotLoggedIn(): void
    {
        $filter = new Admin();
        $result = $filter->before(Services::incomingrequest());

        $this->assertInstanceOf(RedirectResponse::class, $result);
        $this->assertSame('', $result->getBody());
        $this->assertStringContainsString('login', $result->getHeaderLine('Location'));
    }

    public function testRedirectsToHomeWhenLoggedInAsClient(): void
    {
        $session = Services::session();
        $session->set([
            'logged_in' => true,
            'perfil_id' => '2',
        ]);

        $filter = new Admin();
        $result = $filter->before(Services::incomingrequest());

        $this->assertInstanceOf(RedirectResponse::class, $result);
        $this->assertSame('', $result->getBody());
        $this->assertSame('No tienes permisos para acceder a esta sección.', $session->getFlashdata('error'));
    }

    public function testAllowsAccessWhenLoggedInAsAdmin(): void
    {
        $session = Services::session();
        $session->set([
            'logged_in' => true,
            'perfil_id' => '1',
        ]);

        $filter = new Admin();
        $result = $filter->before(Services::incomingrequest());

        $this->assertNull($result);
    }
}
