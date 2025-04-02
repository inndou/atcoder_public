<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$lrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$lrs[] = explode(' ', $stdin);
}

