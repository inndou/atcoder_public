<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$firsts = array_fill(0, $n, 0);
$seconds = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--;$b--;
    $firsts[$a] ??= 0;
    $firsts[$a] ++;
    $seconds[$a][$b] ??= 0;
    $seconds[$a][$b] ++;
}

arsort($firsts);
$top1 = array_keys($firsts)[0] + 1;
$top2 = array_keys($firsts)[1] + 1;
for($i = 0; $i < $n; $i++) {
    if($i + 1 === $top1) {
        $top = $top2;
    } else {
        $top = $top1;
    }
    $compares = [];
    foreach($seconds[$i] as $key => $value) {
        $compares[$key] = $value + $firsts[$key];
    }
    if(count($compares) === 0) {
        echo $top . PHP_EOL;
    } else {
        ksort($compares);
        arsort($compares);
        $top_other = array_keys($compares)[0] + 1;
        if($compares[$top_other - 1] > $firsts[$top - 1]) {
            echo $top_other . PHP_EOL;
        } else if($compares[$top_other - 1] === $firsts[$top - 1]) {
            if($top > $top_other) {
                echo $top_other . PHP_EOL;
            } else {
                echo $top . PHP_EOL;
            }
        } else {
            echo $top . PHP_EOL;
        }
    }
}



