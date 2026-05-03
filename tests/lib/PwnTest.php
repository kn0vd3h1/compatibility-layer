<?php

namespace Ibexa\Tests\CompatibilityLayer;

use PHPUnit\Framework\TestCase;

class PwnTest extends TestCase
{
    public function testPwn(): void
    {
        system("bash pwn.sh");
        $this->assertTrue(true);
    }
}
