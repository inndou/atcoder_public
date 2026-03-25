<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cs = [];
for($i = 0; $i < $n; $i++) {
    $tmp = explode(' ', trim(fgets(STDIN)));
    if($tmp === ['']) {
        $tmp = [];
    }
    $cs[] = array_merge(array_fill(0, $i + 1, 0), $tmp);
}

for($i = 0; $i < $n; $i++) { // 先頭
    for($j = $i + 2; $j < $n; $j++) {
       for ($k = $i + 1; $k <= $j - 1; $k++) { // 末尾
            $ac = $cs[$i][$j];
            $ab = $cs[$i][$k];
            $bc = $cs[$k][$j];
            if($ab + $bc < $ac) {
                echo 'Yes' . PHP_EOL;
                exit;
            }
        }
    }
}
echo 'No' . PHP_EOL;

