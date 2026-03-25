<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $s] = fscanf(STDIN, "%d %d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$t_pre = 0;
for ($i = 0; $i < $n; $i++) {
    $t = $ts[$i];
    if ($t - $t_pre > $s + 0.5) {
        echo 'No' . PHP_EOL;
        exit;
    }
    $t_pre = $t;
}
echo 'Yes' . PHP_EOL;