<?php

use PHPUnit\Framework\TestCase;
use MarsRover\Application\ControlAdapter;
use MarsRover\Domain\Rover;
use MarsRover\Domain\Plateau;

class RoverTest extends TestCase
{
    public function test_rover1_final_position()
    {
        $plateau = new Plateau(5, 5);
        $adapter = new ControlAdapter();

        $rover = new Rover(1, 2, 'N');
        $rover->run( "LMLMLMLMM");

        $this->assertEquals('1 3 N', $rover->getPosition());
    }

    public function test_rover2_final_position()
    {
        $plateau = new Plateau(5, 5);
        $adapter = new ControlAdapter();

        $rover = new Rover(3, 3, 'E');
        $rover->run("MMRMMRMRRM");

        $this->assertEquals('5 1 E', $rover->getPosition());
    }
}
