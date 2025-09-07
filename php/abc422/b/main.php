<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if($maps[$i][$j] === '.') continue;

        $neighbor_black = 0;
        if(isset($maps[$i + 1][$j]) && $maps[$i + 1][$j] === '#') $neighbor_black++;
        if(isset($maps[$i][$j + 1]) && $maps[$i][$j + 1] === '#') $neighbor_black++;
        if(isset($maps[$i - 1][$j]) && $maps[$i - 1][$j] === '#') $neighbor_black++;
        if(isset($maps[$i][$j - 1]) && $maps[$i][$j - 1] === '#') $neighbor_black++;

        if($neighbor_black === 0) {
            echo "No" . PHP_EOL;
            exit;
        }

        if($neighbor_black % 2 !== 0) {
            echo "No" . PHP_EOL;
            exit;
        }
    }
}

echo "Yes" . PHP_EOL;

