<?php


[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");

if(strstr($s, 'ab') || strstr($s, 'ba')) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}


