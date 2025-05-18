<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$stack = [];
for($i = 0; $i < $n; $i++) {
    $ball_add = $as[$i];
    while (true) {
        if(count($stack) == 0) {
            $stack[] = $ball_add;
            break;
        }
        $ball_end = $stack[count($stack) - 1];
        if($ball_end === $ball_add) {
            $hoge = array_pop($stack);
            $ball_add = $hoge + 1;
        } else {
            $stack[] = $ball_add;
            break;
        }
    }

}
echo count($stack) . PHP_EOL;
