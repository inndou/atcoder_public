<?php

//[$n] = fscanf(STDIN, "%d");
[$t, $x] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 0; $i <= $t; $i++) {
    $a = $as[$i];
    if($i === 0) {
        $anss[] = [0, $a];
    }

    $a_pre = $anss[count($anss) - 1][1];
    if(abs($a - $a_pre) >= $x) {
        $anss[] = [$i, $a];
    }
}
//print_r($anss);
for($i = 0; $i < count($anss); $i++) {
    echo $anss[$i][0], ' ', $anss[$i][1] . PHP_EOL;
}

