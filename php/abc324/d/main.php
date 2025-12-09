<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_dists = [];
for($j = 0; $j < strlen($s); $j++) {
    $s_dists[$s[$j]] ??= 0;
    $s_dists[$s[$j]]++;
}
ksort($s_dists);

$max = 10 ** $n;
$ans = 0;
for($i = 0; $i * $i <= $max; $i++) {
    $target = str_pad(strval($i * $i), $n, '0'); // TODO 桁数の補完
    $target_dists = [];
    for($j = 0; $j < strlen($target); $j++) {
        $target_dists[$target[$j]] ??= 0;
        $target_dists[$target[$j]]++;
    }
    ksort($target_dists);

    $is_ok = true;
    foreach($s_dists as $key => $value) {
        if(isset($target_dists[$key]) === true && $target_dists[$key] === $value) {
        } else {
            $is_ok = false;
            break;
        }
    }

    if($is_ok === true) {
        $ans++;
    }
}
echo $ans . PHP_EOL;

