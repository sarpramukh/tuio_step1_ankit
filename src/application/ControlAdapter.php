<?php 
namespace MarsRover\Application;

use MarsRover\Domain\Plateau; 
use MarsRover\Domain\Rover;
use MarsRover\Application\RoverControlPort;

class ControlAdapter implements RoverControlPort {
    public function run($lines)
    {
        $output = [];
        $plateau = null;

        foreach ($lines as $i => $line) {
            $line = trim($line);
            if($line == "") continue;

            if(str_starts_with($line,'Plateau')) {
                $coordinates = explode(':', $line)[1];
                $x = explode(' ', $coordinates)[0];
                $y = explode(' ', $coordinates)[1];

                $plateau = new Plateau($x, $y);
            }
            else if (str_contains($line, 'Landing')) {
            
                $rovername = explode(':', $line)[0];
                $data = explode(':', $line)[1];

                $x = explode(' ', $data)[0];
                $y = explode(' ', $data)[1];
                $dir = explode(' ', $data)[2];

                $rover = new Rover($x, $y, $dir);

                // next line
                $next = trim($lines[$i+1]);
                $instruction = explode(':', $next)[1];
                $rover->run($instruction);

                $output[] = "$rovername : " . $rover->getPosition();

            }

            
        }   

        return $output;
    }
}