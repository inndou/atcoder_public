<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < strlen($s); $i++) {
    $dists[$s[$i]] ??= 0;
    $dists[$s[$i]]++;
}

arsort($dists);

$min = 0;
$cs = [];
foreach($dists as $c => $cnt) {
    if($cnt >= $min) {
        $cs[] = $c;
        $min = $cnt;
    } else {
        break;
    }
}

$ans = '';
for($i = 0; $i < strlen($s); $i++) {
    if(in_array($s[$i], $cs) === false) {
        $ans .= $s[$i];
    }
}

echo $ans . PHP_EOL;


