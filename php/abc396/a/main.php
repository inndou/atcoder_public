<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_pre = $as[1];
$a_pre2 = $as[0];
for($i = 2; $i < $n; $i++) {
    $a = $as[$i];
    if($a === $a_pre && $a === $a_pre2) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
    $a_pre2 = $a_pre;
    $a_pre = $a;
}
echo 'No' . PHP_EOL;