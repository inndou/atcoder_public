<?php

[$x, $y] = fscanf(STDIN, "%d %d");

if($x > $y && $x - $y <= 3) {
	echo 'Yes' . PHP_EOL;
} else if($x < $y && $y - $x <= 2) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}


