<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$ctz = base_convert($n, 10, 2);
$ctz = conv($n);
$ans = 0;
//echo $ctz . PHP_EOL;
for($i = strlen($ctz) - 1; $i >= 0; $i--) {
    if($ctz[$i] === "0") {
        $ans++;
    } else {
        break;
    }
}
echo $ans . PHP_EOL;


function conv($n) {
    $result = '';
    while($n > 0) {
        $result = ($n % 2) . $result;
        $n = intdiv($n, 2);
    }

    return (string)$result;
}


