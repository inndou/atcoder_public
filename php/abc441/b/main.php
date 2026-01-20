<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
[$q] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $q; $i++) {
    [$w] = fscanf(STDIN, "%s");
    $is_takahashi = true;
    for($j = 0; $j < strlen($w); $j++) {
        if(str_contains($s, $w[$j]) === false) {
            $is_takahashi = false;
            break;
        }
    }
    $is_aoki = true;
    for($j = 0; $j < strlen($w); $j++) {
        if(str_contains($t, $w[$j]) === false) {
            $is_aoki = false;
            break;
        }
    }

    if(
        ($is_takahashi && $is_aoki)
        || (!$is_takahashi && !$is_aoki)
    ) {
        echo 'Unknown' . PHP_EOL;
    } else if($is_takahashi) {
        echo 'Takahashi' . PHP_EOL;
    } else {
        echo 'Aoki' . PHP_EOL;
    }
}


// TODO 20260118 記述する速度が遅い