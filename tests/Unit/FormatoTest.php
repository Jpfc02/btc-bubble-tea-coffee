<?php

namespace Tests\Unit;

use App\Support\Formato;
use PHPUnit\Framework\TestCase;

class FormatoTest extends TestCase
{
    public function test_formatea_colones(): void
    {
        $this->assertSame("₡2\u{00A0}137\u{00A0}500", Formato::colones(2137500));
        $this->assertSame("₡1\u{00A0}500,50", Formato::colones('1500.5'));
        $this->assertSame('₡0', Formato::colones(null));
    }
}
