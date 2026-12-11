<?php

interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable {
    private array $logs = [];

    public function __construct(public string $title, public string $text) {}

    public function log(string $message): void {
        $this->logs[] = date('Y-m-d H:i:s') . " - " . $message;
    }

    public function getLogs(): array {
        return $this->logs;
    }

    public function save(): bool {
        $this->log("Статья '{$this->title}' сохранена");
        return true;
    }

    public function load(int $id): mixed {
        $this->log("Загружена статья с ID: $id");
        return "Данные статьи с ID $id (заглушка)";
    }
}

// Демонстрация
$article = new Article("Мой первый пост", "Текст поста");
$article->save();
$article->load(1);

echo "<pre>";
print_r($article->getLogs());
echo "</pre>";

// Бонусная функция (*)
function process(Storable $item): void {
    $item->save();
}

process($article);