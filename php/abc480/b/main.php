<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
$anss = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $ss[] = $s;
    $anss[$s] = 0;
}

for($i = 0; $i < $m; $i++) {
    [$t] = fscanf(STDIN, "%s");
    $match_cnt = 0;
    $match_name = '';
    for($j = 0; $j < $n; $j++) {
        $s = $ss[$j];
        if(strlen($s) === strlen($t)) {
            if($s === $t) {
                $anss[$s]++;
                continue 2;
            } else {
                $match_chr_cnt = 0;
                for($k = 0; $k < strlen($s); $k++) {
                    if($s[$k] === $t[$k]) {
                        $match_chr_cnt++;
                    }
                }
                if($match_chr_cnt === strlen($s) - 1) {
                    $match_name = $s;
                    $match_cnt++;
                }
            }
        }
    }

     if($match_cnt === 1) {
         $anss[$match_name]++;
     }
}
echo implode(' ', $anss) . PHP_EOL;

