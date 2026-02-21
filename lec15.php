<?php 

class Product{
    public string $name;
    public float $price;
    public string $brand;
    public string $image;
    public string $description;
    public int $tax ;

    function __construct(string $name, float $price, string $brand, string $image, string $description, int $tax) {
        $this->name = $name;
        $this->price = $price;
        $this->brand = $brand;
        $this->image = $image;
        $this->description = $description;
        $this->tax = $tax;
    }

    function getName(){
        return $this->name;
    }

    function priceAfterDiscount($discount){
        return $this->price - ($this->price * $discount / 100);
    }

    function getFinalPrice(){
        return $this->price + ($this->price * $this->tax / 100);
    }
}
$product1 = new Product(
    "Wireless Headphones",
    250,
    "Sony",
    "headphones.jpg",
    "Noise cancelling wireless headphones.",
    12
);

echo "<h3>Product Details</h3>";
echo "Name: " . $product1->getName() . "<br>";
echo "Original Price: $" . $product1->price . "<br>";
echo "Price After 15% Discount: $" . $product1->priceAfterDiscount(15) . "<br>";
echo "Final Price With Tax: $" . $product1->getFinalPrice() . "<br><hr>";



$product2 = new Product(
    "4K Smart TV",
    1500,
    "LG",
    "tv.jpg",
    "Ultra HD Smart Television with HDR support.",
    18
);

echo "<h3>Product Details</h3>";
echo "Name: " . $product2->getName() . "<br>";
echo "Original Price: $" . $product2->price . "<br>";
echo "Price After 20% Discount: $" . $product2->priceAfterDiscount(20) . "<br>";
echo "Final Price With Tax: $" . $product2->getFinalPrice() . "<br>";