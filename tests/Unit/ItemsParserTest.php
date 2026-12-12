<?php

namespace EveBuyback\\Tests\\Unit;

use EveBuyback\\Services\\ItemsParser;
use PHPUnit\\Framework\\TestCase;

class ItemsParserTest extends TestCase
{
    public function test_it_parses_tab_separated_inventory_rows_and_combines_duplicates(): void
    {
        $items = (new ItemsParser())->parse("Tritanium\\t1,000\\nPyerite  20\\nTritanium\\t500");

        $this->assertCount(2, $items);
        $this->assertSame('Tritanium', $items[0]['name']);
        $this->assertSame(1500.0, $items[0]['quantity']);
        $this->assertSame('Pyerite', $items[1]['name']);
        $this->assertSame(20.0, $items[1]['quantity']);
    }

    public function test_it_supports_name_x_quantity_and_name_only_rows(): void
    {
        $items = (new ItemsParser())->parse("Megacyte x 12\\nZydrine");

        $this->assertSame(12.0, $items[0]['quantity']);
        $this->assertSame(1.0, $items[1]['quantity']);
    }

    public function test_it_ignores_blank_and_header_rows(): void
    {
        $items = (new ItemsParser())->parse("Item\\tQuantity\\n\\nTritanium\\t10");

        $this->assertCount(1, $items);
        $this->assertSame('Tritanium', $items[0]['name']);
    }
}
