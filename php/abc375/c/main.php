<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

for($i = 0; $i < $n; $i++) {
	for($j = 0; $j < $n; $j++) {
		// TODO: ここで条件分岐を行う
		echo $maps[$j][$i];
	}
	echo PHP_EOL;
}

