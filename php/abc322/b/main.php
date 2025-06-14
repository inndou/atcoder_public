<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(
    substr($t, 0, strlen($s)) === $s // head
    && substr($t, strlen($t) - strlen($s), strlen($s)) === $s // tail
) {
    echo 0 . PHP_EOL;

} else if(
    substr($t, 0, strlen($s)) === $s // head
) {
    echo 1 . PHP_EOL;
} else if(
    substr($t, strlen($t) - strlen($s), strlen($s)) === $s // tail
) {
    echo 2 . PHP_EOL;
} else {
    echo 3 . PHP_EOL;
}

