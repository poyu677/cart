<?php

namespace poyu\cart;

class Product
{
    private mixed $name = "";
    private int $price = 0;
    private string $tag = "";

    public function __construct(mixed $name, int $price, string $tag)
    {
        //check price
        if ($price < 0) {
            throw new \Exception("Invalid price");
        }

        //check tag : invalid tag only consists og G, R
        if ($tag !== "G" and $tag !== "R") {
            throw new \Exception("Invalid tag");
        }

        $this->name = $name;
        $this->price = $price;
        $this->tag = $tag;
    }

    public function getName(): mixed
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getTag(): string
    {
        return $this->tag;
    }
}
