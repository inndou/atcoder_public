<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
	$n = intval($stdin);

    $n_len = strlen((string)$n);
    $num_max = PHP_INT_MIN;
    for($packet_len = $n_len - 1; $packet_len >= 1; $packet_len--) {
        // 割り切れる場合、可能性あり
        if($n_len % $packet_len === 0) {
            $packets = str_split((string)$n, $packet_len);
            $packet_count = count($packets);
            $candidate = (int)$packets[0];
            foreach ($packets as $packet) {
                if(str_repeat((string)$candidate, $packet_count) > $n) {
                    $candidate--;
                    continue;
                }
            }
            $num_max = max($num_max, str_repeat((string)$candidate, $packet_count));
        }
    }

    if(preg_match('/(^0+$|^9+$)/', $num_max)) {
        if(preg_match('/(^0+$|^9+$)/', $n)) {
            $ans = $n;
        } else {
            $ans = str_repeat('9', $n_len - 1);
        }
    } else {
        $ans = $num_max;
    }
    echo $ans . PHP_EOL;
}

