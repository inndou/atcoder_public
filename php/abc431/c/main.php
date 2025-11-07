<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($hs);
rsort($bs);

$j = 0;
$ans = 0;
for($i = 0; $i < $m; $i++) {
    while($j < $n && $hs[$j] > $bs[$i]) {
        $j++;
    }

    if($j >= $n) {
        break;
    }
//    echo $hs[$j] . ':' . $bs[$i] . PHP_EOL;

    $ans++;
    $j++;
}
//echo $ans . PHP_EOL;
if($ans >= $k) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

