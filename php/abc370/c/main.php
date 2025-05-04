<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$anss = [];
while (true) {
// 1セット目
    $candidates = [];
    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] !== $t[$i]) {
            $s_tmp = $s;
            $s_tmp[$i] = $t[$i];
            $candidates[] = $s_tmp;
        }
    }

    if(count($candidates) === 0) {
        break;
    }

    sort($candidates);
    $s = reset($candidates);
    $anss[] = $s;
}

echo count($anss) . PHP_EOL;
if(count($anss) > 0) {
    echo implode(PHP_EOL, $anss) . PHP_EOL;
}


















//$n = strlen($s);
//$diff_smalls = [];
//$diff_bigs = [];
//$sames = [];
//for($i = 0; $i < $n; $i++) {
//	if ($s[$i] !== $t[$i]) {
//		if($s[$i] < $t[$i]) {
//			$diff_bigs[$i] = $t[$i];
//		} else {
//			$diff_smalls[$i] = $t[$i];
//		}
//	}
//}
//
//ksort($diff_smalls, SORT_NUMERIC);
//krsort($diff_bigs, SORT_NUMERIC);
//
//$anss = [];
//$s_changed = $s;
//foreach ($diff_smalls as $i => $diff_small) {
//	$s_changed = substr_replace($s_changed, $diff_small, $i, 1);
//	$anss[] = $s_changed;
//}
//
//foreach ($diff_bigs as $i => $diff_big) {
//	$s_changed = substr_replace($s_changed, $diff_big, $i, 1);
//	$anss[] = $s_changed;
//}
//
//echo count($anss) . PHP_EOL;
//foreach ($anss as $ans) {
//	echo $ans . PHP_EOL;
//}