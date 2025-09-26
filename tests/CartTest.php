<?php

use poyu\cart\Cart;
use poyu\cart\Product;

class CartTest extends \PHPUnit\Framework\TestCase
{
    private $products = null;
    private $cart = null;

    public function setUp(): void
    {
        //set up products...
        $this->products = array(
            new Product("R1", 100, "R"),
            new Product("R2", 200, "R"),
            new Product("G1", 150, "G"),
            new Product("G2", 250, "G")
        );

        $this->cart = new Cart();
    }

    public function tearDown(): void
    {
        $this->products = null;
        $this->cart = null;
    }

    public function testInvalidPair()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Product cannot be paired");
        $this->cart->addProduct($this->products[0]);
        $this->cart->checkout();
    }

    public function testInvalidPair2()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Product cannot be paired");
        $this->cart->addProduct($this->products[0]);
        $this->cart->addProduct($this->products[1]);
        $this->cart->checkout();
    }

    public function testInvalidPair3()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Product cannot be paired");
        $this->cart->addProduct($this->products[0]);
        $this->cart->addProduct($this->products[1]);
        $this->cart->addProduct($this->products[2]);
        $this->cart->checkout();
    }

    public function testInvalidPair4()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Product cannot be paired");
        $this->cart->addProduct($this->products[0]);
        $this->cart->addProduct($this->products[0]);
        $this->cart->checkout();
    }

    public function testValidPairAndTotal()
    {
        $this->cart->addProduct($this->products[0]);
        $this->cart->addProduct($this->products[2]);
        
        $this->assertEquals(true, $this->cart->checkout());
        $this->assertEquals(
            (int)((100 + 150)*0.75),
            $this->cart->getTotal()
        );
    }
    
    public function testValidPairAndTotal2()
    {
        $this->cart->addProduct($this->products[0]);
        $this->cart->addProduct($this->products[1]);
        $this->cart->addProduct($this->products[2]);
        $this->cart->addProduct($this->products[3]);
        
        $this->assertEquals(true, $this->cart->checkout());
        $this->assertEquals(
            (int)((100 + 200 + 150 + 250)*0.75),
            $this->cart->getTotal()
        );
    }
}
