<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$lines = array_fill(0, $n, false);
$ans = 0;
for ($i = 0; $i < $q; $i++) {
    $a = $as[$i] - 1;

    if($lines[$a] === false) { // white
        $lines[$a] = true;
        if(
            (isset($lines[$a - 1]) && $lines[$a - 1] === true)
            && (isset($lines[$a + 1]) && $lines[$a + 1] === true)
        ) {
            $ans--;
        } else if (
            (isset($lines[$a - 1]) && $lines[$a - 1] === true)
            || (isset($lines[$a + 1]) && $lines[$a + 1] === true)
        ) {
            // そのまま
        } else {
            $ans++;
        }
    } else {
        $lines[$a] = false;
        if(
            (isset($lines[$a - 1]) && $lines[$a - 1] === true)
            && (isset($lines[$a + 1]) && $lines[$a + 1] === true)
        ) {
            $ans++;
        } else if (
            (isset($lines[$a - 1]) && $lines[$a - 1] === true)
            || (isset($lines[$a + 1]) && $lines[$a + 1] === true)
        ) {
            // そのまま
        } else {
            $ans--;
        }
    }
    echo $ans . PHP_EOL;
}

