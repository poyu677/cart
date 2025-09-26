<?php

use poyu\cart\Product;

class ProductTest extends \PHPUnit\Framework\TestCase
{
    public function testConstructorSimple()
    {
        $product = new Product("Product", 100, "G");
        $this->assertEquals("Product", $product->getName());
        $this->assertEquals(100, $product->getPrice());
        $this->assertEquals("G", $product->getTag());
    }

    public function testConstructorPriceException()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Invalid price");
        $product = new Product("Product", -10, "G");
    }

    public function testConstructorTagException()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Invalid tag");
        $product = new Product("Product", 100, "A");
    }
}
