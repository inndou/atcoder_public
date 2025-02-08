<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
$qs = array_map('intval', explode(' ', trim(fgets(STDIN))));

//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ps_flip = array_flip($ps);
$qs_flip = array_flip($qs);
$anss = [];
for($i = 1; $i <= $n; $i++) {
    $value1 = $qs_flip[$i];
    $value2 = $ps[$value1];
    $anss[] = $qs[$value2 - 1];
}

echo implode(' ', $anss) . PHP_EOL;