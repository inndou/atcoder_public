<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_flip($as);
$anss = array_fill(0, $n, -1);
for($i = $n - 1; $i >= 0; $i--) {
    if(isset($as[$i + 1])) {
        $anss[$i] = 0;
        $cnt = 0;
    } else {
        $cnt++;
        $anss[$i] = $cnt;
    }
}

foreach($anss as $ans) {
    echo $ans . PHP_EOL;
}
