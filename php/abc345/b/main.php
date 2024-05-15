<?php

[$x] = fscanf(STDIN, "%d");

if($x > 0) {
	echo intdiv($x + 9, 10) . PHP_EOL;
} else {
	echo intdiv($x, 10) . PHP_EOL;
}


