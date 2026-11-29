<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$n_pre = $n;
$n_set = [];
while(true) {
    $n_cur = 0;
    for ($i = 0; $i < strlen($n_pre); $i++) {
        $n_cur += strval($n_pre)[$i] ** 2;
    }
    if(isset($n_set[$n_cur])) {
        echo 'No' . PHP_EOL;
        exit;
    }
    $n_set[$n_cur] = true;
    if($n_cur === 1) {
        break;
    }
    $n_pre = $n_cur;
}

echo 'Yes' . PHP_EOL;

