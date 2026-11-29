<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$x1, $y1, $r1, $x2, $y2, $r2] = fscanf(STDIN, "%d %d %d %d %d %d");
    if(($x2 - $x1) ** 2 + ($y2 - $y1) ** 2 <= ($r1 + $r2) ** 2) {
        if($r1 > $r2) {
            [$r1, $r2] = [$r2, $r1];
        }
        if (($x2 - $x1) ** 2 + ($y2 - $y1) ** 2 < ($r1 - $r2) ** 2) {
            echo 'No' . PHP_EOL;
        } else {
            echo 'Yes' . PHP_EOL;
        }
    } else {
        echo 'No' . PHP_EOL;
    }
}
