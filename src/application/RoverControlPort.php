<?php 
namespace MarsRover\Application;

interface RoverControlPort{
    public function run ($commands);
}