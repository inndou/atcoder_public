<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
	[$n, $k] = fscanf(STDIN, "%d %d");
	$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
	$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));

    sort($bs);






}

