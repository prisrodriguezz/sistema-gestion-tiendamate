<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ValidacionHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('validacionPersonalizada');
    }

    public function testNoSpacesAcceptsValidPassword(): void
    {
        $error = null;
        $this->assertTrue(no_spaces('ClaveSegura123', $error));
        $this->assertNull($error);
    }

    public function testNoSpacesRejectsPasswordWithSpaces(): void
    {
        $error = null;
        $this->assertFalse(no_spaces('Clave con espacios', $error));
        $this->assertSame('La contraseña no debe contener espacios.', $error);
    }
}
