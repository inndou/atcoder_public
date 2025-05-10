<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$k = 1;
for($i = 1; $i <= $n; $i++) {
	for($j = 1; $j <= $n; $j++) {
		// TODO: ここで条件分岐を行う
        $x = $j;
        $y = $n + 1 - $i;
//        $x = $i;
//        $y = $j;
        if($x < $k || $n + 1 - $k < $x || $y < $k || $n + 1 - $k < $y) {
            echo $maps[$i - 1][$j - 1];
        } else {
            echo $maps[$x - 1][$y - 1];
        }
        $k++;
	}
	echo PHP_EOL;
}

