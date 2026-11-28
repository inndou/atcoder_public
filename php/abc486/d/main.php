<?php

[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n + 1, []);
$dps[0][1] = 0;
$ans = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
    [$l_cur, $p_cur] = fscanf(STDIN, "%d %d");
    if($i === $n - 1) {
        $hoge = '';
    }
    foreach ($dps[$i] as $l_pre => $p_pre) {
        // 戦える
        if ($l_cur <= $l_pre) {
            if (isset($dps[$i + 1][$l_pre + 1])) {
                $dps[$i + 1][$l_pre + 1] = min($dps[$i + 1][$l_pre + 1], $p_pre + $p_cur);
            } else {
                $dps[$i + 1][$l_pre + 1] = $p_pre + $p_cur;
            }
            if($i === $n - 1) {
                $ans = min($ans, $p_pre + $p_cur);
            }
        }
        if (isset($dps[$i + 1][$l_pre])) {
            $dps[$i + 1][$l_pre] = min($dps[$i + 1][$l_pre], $p_pre);
        } else {
            $dps[$i + 1][$l_pre] = $p_pre;
        }
    }
}
//print_r($dps[$n]);
if($ans === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
} else {
    echo $ans . PHP_EOL;
}