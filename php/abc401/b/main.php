<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$is_login = false;
$page_type = '';
$ans = 0;
while ($stdin = trim(fgets(STDIN))) {
    if ($stdin === 'login') {
        $is_login = true;
    } elseif ($stdin === 'logout') {
        $is_login = false;
    }

    if($stdin === 'public') {
    } else if($stdin === 'private') {
        if($is_login === false) {
            $ans++;
        }
    }
}
echo $ans . PHP_EOL;

