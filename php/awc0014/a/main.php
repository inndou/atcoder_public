<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $r, $t] = fscanf(STDIN, "%d %d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 0; $i < $n; $i++) {
    $p = $ps[$i];
    $anss[] = min($r, intdiv($t, $p));
}
echo implode(' ', $anss) . PHP_EOL;

