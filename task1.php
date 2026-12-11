<?php

interface Shape {
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape {
    public function __construct(private float $width, private float $height) {}

    public function area(): float {
        return $this->width * $this->height;
    }

    public function perimeter(): float {
        return 2 * ($this->width + $this->height);
    }
}

class Circle implements Shape {
    public function __construct(private float $radius) {}

    public function area(): float {
        return pi() * $this->radius ** 2;
    }

    public function perimeter(): float {
        return 2 * pi() * $this->radius;
    }
}

// Демонстрация полиморфизма
$shapes = [
    new Rectangle(10, 5),
    new Circle(7),
    new Rectangle(4, 4), // Квадрат - это тоже прямоугольник
];

echo "<pre>";
foreach ($shapes as $shape) {
    $className = get_class($shape);
    $area = round($shape->area(), 2);
    $perimeter = round($shape->perimeter(), 2);
    echo "$className: Площадь = $area, Периметр = $perimeter\n";
}
echo "</pre>";