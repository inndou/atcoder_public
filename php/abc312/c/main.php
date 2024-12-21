<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);
rsort($bs);

foreach ($as as $key => $a) {
    $ok = -1;
    $ng = $m;
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($bs[$mid] >= $a) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    if ($ok !== -1 && $ok <= $key) {
        echo $a . PHP_EOL;
        exit;
    }
}

echo max($bs) + 1 . PHP_EOL;





















