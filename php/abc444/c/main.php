<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);
$a2s = $as;


// 左右か右だけ

$ans = [];

 // 右だけ
$i = count($as) - 1;
$max = $as[$i];
while(true) {
    if(isset($as[$i]) && $as[$i] == $max) {
        array_pop($as);
        $i--;
    } else {
        // 左右から
        $a_length = count($as);
        if($a_length % 2 === 0) {
            for($j = 0; $j < intdiv($a_length, 2) ; $j++) {
                if($as[$j] + $as[$a_length - $j - 1] == $max) {
                } else {
                    break 2;
                }
            }
            $ans[] = $max;
            break;
        } else {
            break;
        }
    }
}

// 左右から
$a_length = count($a2s);
$max = $a2s[0] + $a2s[$a_length - 1];
if($a_length % 2 === 0) {
    for($j = 0; $j < intdiv($a_length, 2) ; $j++) {
        if($a2s[$j] + $a2s[$a_length - $j - 1] == $max) {
        } else {
            echo implode(' ', $ans) . PHP_EOL;
            exit;
        }
    }
    $ans[] = $max;
}

echo implode(' ', $ans) . PHP_EOL;








