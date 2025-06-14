<?php

[$n] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$s_pre = 10;
for ($i = 0; $i < strlen($n); $i++) {
    $s_cur = substr($n, $i, 1);
    if($s_cur >= $s_pre) {
        echo 'No' . PHP_EOL;
        exit;
    }
    $s_pre = $s_cur;
}
echo 'Yes' . PHP_EOL;