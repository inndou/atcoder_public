<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $r] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$l0 = -1;
for($i = 0; $i < $r; $i++) {
    if($ls[$i] === 0) {
        $l0 = $i;
        break;
    }
}

$r0 = -1;
for($i = $n - 1; $i >= $r; $i--) {
    if($ls[$i] === 0) {
        $r0 = $i;
        break;
    }
}

//echo $l0 . ' ' . $r0 . PHP_EOL;
if($l0 === -1) {
    $l0 = $r;
}
if($r0 === -1) {
    $r0 = $r - 1;
}

$ans = 0;
for($i = $l0; $i <= $r0; $i++) {
    if($ls[$i] === 1) {
        $ans++;
        $ls[$i] = 0;
    }
}

for($i = 0; $i < $n; $i++) {
    if($ls[$i] === 0) {
        $ans++;
    }
}

echo $ans . PHP_EOL;





