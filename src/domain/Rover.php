<?php 
namespace MarsRover\Domain;

class Rover {
    public $directions = ['N','E','S','W'];

    public $x, $y, $direction;
    public function __construct($x, $y, $direction) {
        $this->x = $x;
        $this->y = $y;  
        $this->direction = $direction;
    }

    public function run ($commands) {
        foreach (str_split(trim($commands)) as $command) {
        
            if ($command === 'L') {
                $this->turnLeft();
            } elseif ($command === 'R') {
                $this->turnRight();
            } elseif ($command === 'M') {
                $this->move();
            }
        }
    }

    public function turnLeft () {
        $index = array_search($this->direction, $this->directions);
        $this->direction = $this->directions[($index + 3) % 4];
    }

    public function turnRight () {
        $index = array_search($this->direction, $this->directions);
        $this->direction = $this->directions[($index + 1)%4];
    }

    public function move () {
        $newX = $this->x;
        $newY = $this->y;

        switch ($this->direction) {
            case 'N': $newY++; break;
            case 'E': $newX++; break;
            case 'S': $newY--; break;
            case 'W': $newX--; break;
        }
        
        $this->x = $newX;
        $this->y = $newY;
    }

    public function getPosition() {
        return "{$this->x} {$this->y} {$this->direction}";
    }
}