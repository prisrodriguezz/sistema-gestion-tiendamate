<?php

use App\Filters\Auth;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

/**
 * @internal
 */
final class AuthFilterTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::session()->destroy();
    }

    public function testRedirectsToLoginWhenNotLoggedIn(): void
    {
        $filter = new Auth();
        $result = $filter->before(Services::incomingrequest());

        $this->assertInstanceOf(RedirectResponse::class, $result);
        $this->assertSame('', $result->getBody());
        $this->assertStringContainsString('login', $result->getHeaderLine('Location'));
    }

    public function testAllowsAccessWhenLoggedIn(): void
    {
        $session = Services::session();
        $session->set([
            'logged_in' => true,
            'perfil_id' => '2',
        ]);

        $filter = new Auth();
        $result = $filter->before(Services::incomingrequest());

        $this->assertNull($result);
    }
}
