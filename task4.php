<?php

// Вспомогательный трейт для части Б (чтобы файл был автономным)
trait SimpleLoggable {
    private array $logs = [];
    public function log(string $message): void { 
        $this->logs[] = date('H:i:s') . " - " . $message; 
    }
    public function printLogs(): void { 
        echo "Логи продукта:\n" . implode("\n", $this->logs) . "\n"; 
    }
}

trait JsonExporter {
    public function describe(): string {
        return json_encode(['type' => 'Report', 'format' => 'JSON']);
    }
}

trait XmlExporter {
    public function describe(): string {
        return '<report><format>XML</format></report>';
    }
}

class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }
}

trait CrudOperations {
    use SimpleLoggable; // Трейт использует другой трейт

    public function create(): void {
        $this->log("Запись продукта создана");
    }
}

class Product {
    use CrudOperations;
}

// Демонстрация Части А
$report = new Report();
echo "JSON: " . $report->describe() . "\n";
echo "XML: " . $report->describeAsXml() . "\n\n";

// Демонстрация Части Б
$product = new Product();
$product->create();
$product->printLogs();