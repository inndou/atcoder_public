<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$tmp = $bs;
rsort($bs);
arsort($tmp);
$keys = array_keys($tmp);

$j = 0;
$anss = [];
for($i = 0; $i < $m; $i++) {
    $b = $bs[$i];

    $is_eated = false;
    while ($j < $n) {
        if($as[$j] <= $b) {
            $anss[] = $j + 1;
            $is_eated = true;
            break;
        } else {
            $j++;
        }
    }

    if($is_eated === false) {
        $anss[] = -1;
    }
}

asort($keys);
foreach ($keys as $tmp => $key) {
    echo $anss[$tmp] . PHP_EOL;
}


