<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
$imos = array_fill(0, $n + 2, 0);
$lrs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$l, $r] = array_map('intval', explode(' ', $stdin));
    $imos[$l] += 1;
    $imos[$r + 1] -= 1;
}

$cums = array_fill(0, $n + 2, 0);
for ($i = 1; $i <= $n + 1; $i++) {
    $cums[$i] += $cums[$i - 1] + $imos[$i];
}

for($i = 1; $i <= $n; $i++) {
    if ($cums[$i] % 2 == 0) {
        echo $s[$i - 1];
    } else {
        echo $t[$i - 1];
    }
}
echo PHP_EOL;

