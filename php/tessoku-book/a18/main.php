<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $s] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n + 1, array_fill(0, $s + 1, false));
$dps[0][0] = true;
for($i = 1; $i <= $n; $i++){
    $a = $as[$i - 1];
    for($j = 0; $j <= $s; $j++){
        if($j - $a >= 0 && $dps[$i - 1][$j - $a]){
            $dps[$i][$j] = true;
        }
        if($dps[$i - 1][$j]){
            $dps[$i][$j] = true;
        }
    }
}

//print_r($dps);
if($dps[$n][$s] === true){
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

