<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");


if(strcmp($s, $t) === 0) {
	echo 'same' . PHP_EOL;
} elseif(strcasecmp($s, $t) === 0) {
	echo 'case-insensitive' . PHP_EOL;
} else {
	echo 'different' . PHP_EOL;
}
