<?php

//[$n] = fscanf(STDIN, "%d");
[$m, $d] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$s] = fscanf(STDIN, "%s");


$anss = array_fill(0, $m, false);
for($i = 0; $i < $m; $i++) {
    if ($s[$i] !== 'G') {
        continue;
    }
    for ($j = 0; $j < $m; $j++) {
        if (abs($j - $i) <= $d) {
            $anss[$j] = true;
        }
    }
}

$ans = 0;
for($i = 0; $i < $m; $i++) {
    if($anss[$i] === false) $ans++;
}
echo $ans . PHP_EOL;

