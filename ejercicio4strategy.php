<?php

interface OutputStrategy {
    public function output($message);
}

class ConsoleOutput implements OutputStrategy {
    public function output($message) {
        echo $message . PHP_EOL;
    }
}

class JsonOutput implements OutputStrategy {
    public function output($message) {
        echo json_encode(['message' => $message]) . PHP_EOL;
    }
}

class TxtFileOutput implements OutputStrategy {
    private $filePath;

    public function __construct($filePath) {
        $this->filePath = $filePath;
    }

    public function output($message) {
        file_put_contents($this->filePath, $message . PHP_EOL, FILE_APPEND);
    }
}

class MessageOutput {
    private $outputStrategy;

    public function setOutputStrategy(OutputStrategy $outputStrategy) {
        $this->outputStrategy = $outputStrategy;
    }

    public function display($message) {
        $this->outputStrategy->output($message);
    }
}

// Ejemplo de uso
$messageOutput = new MessageOutput();

// Salida por consola
$messageOutput->setOutputStrategy(new ConsoleOutput());
$messageOutput->display("Hola desde la consola!");

// Salida JSON
$messageOutput->setOutputStrategy(new JsonOutput());
$messageOutput->display("Mensaje en formato JSON");

// Salida a archivo TXT
$messageOutput->setOutputStrategy(new TxtFileOutput('salida.txt'));
$messageOutput->display("Mensaje guardado en archivo");

// Demostración de funcionamiento con diferentes tipos de mensaje
$messageOutput->setOutputStrategy(new ConsoleOutput());
$messageOutput->display("Este es un mensaje multilínea:\nLínea 2\nLínea 3");

$messageOutput->setOutputStrategy(new JsonOutput());
$messageOutput->display(["contenido" => "Mensaje en array", "timestamp" => time()]);

?>