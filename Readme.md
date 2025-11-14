
# Project Title
MarsRover application

INPUT FILE : 
Plateau:5 5
Rover1 Landing:1 2 N
Rover1 Instructions:LMLMLMLMM
Rover2 Landing:3 3 E
Rover2 Instructions:MMRMMRMRRM

I created application using domain driven design with adaptor and interface and use composer to add vendor autoload and php unit for testing.

To run app:


## Deployment

To deploy this project run

add vendor and run composer 

```bash
  Composer dump-autoload
```

```bash
  php app.php 
```

## Run test
```bash
vendor/bin/phpunit
```

There is domain - Plateau and Rover
app.php will get file input and call controladaptor.php and call run() method
run() method will parse input file line by line and get position and instructions
from controladaptor.php -> it call rover->run($instrunctions) method
which do left, right or move 

created RoverControlPort interface and implement in ControlAdaptor class.

I added default direction array as  [N, E, S, W] couter clock direction
so if move left from N -> it get ( index and add 3 ) % 4 to get direction W
Same for right turn from N -> it get (index and add 1 )% 4 to get direction E

move will add or minus x or y coordinates based on direction

finally getPosition() will get result which called in controladaptor and display result for both rover


