<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = [];
$dps[0] = [0 => 0];
for($i = 1; $i <= $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");

    foreach ($dps[$i - 1] as $b_pre => $a_cur) {
        if($b_pre + $b <= $w) {
            if(isset($dps[$i][$b_pre + $b])) {
                $dps[$i][$b_pre + $b] = max($dps[$i][$b_pre + $b], $a_cur + $a);
            } else {
                $dps[$i][$b_pre + $b] = $a_cur + $a;
            }
        }
        if(isset($dps[$i][$b_pre])) {
            $dps[$i][$b_pre] = max($dps[$i][$b_pre], $a_cur);
        } else {
            $dps[$i][$b_pre] = $a_cur;
        }
    }
}

echo max($dps[$n]) . PHP_EOL;