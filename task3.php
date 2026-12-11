<?php

trait LoggableTrait {
    private array $logs = [];

    public function log(string $message): void {
        $this->logs[] = date('Y-m-d H:i:s') . " - " . $message;
    }

    public function printLogs(): void {
        echo "Логи:\n" . implode("\n", $this->logs) . "\n";
    }
}

trait Timestampable {
    private string $createdAt;

    public function setCreatedAt(): void {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): string {
        return $this->createdAt;
    }
}

class Order {
    use LoggableTrait, Timestampable;

    public function __construct(private string $itemName) {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$this->itemName}");
    }
}

class User {
    use LoggableTrait;

    public function __construct(private string $name) {
        $this->log("Пользователь {$this->name} вошел в систему");
    }
}

// Демонстрация
$order = new Order("Ноутбук");
$order->printLogs();
echo "Время создания заказа: " . $order->getCreatedAt() . "\n\n";

$user = new User("Иван");
$user->printLogs();