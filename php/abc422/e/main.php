<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = str_split($stdin);
}

print_r($grids);
var_dump($grids);

