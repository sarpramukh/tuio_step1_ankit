<?php 

require __DIR__ . '/vendor/autoload.php';  
use MarsRover\Application\ControlAdapter;

$adaptor = new ControlAdapter();

$input = file("input.txt");

$results = $adaptor->run($input);

foreach ($results as $result) {
    echo $result . PHP_EOL;
}