<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
	$n = intval($stdin);

    // TODO 10000の場合、桁下がりあり
    $n_len = strlen((string)$n);
    $num_max = PHP_INT_MIN;
    for($packet_len = $n_len - 1; $packet_len >= 1; $packet_len--) {
        // 割り切れる場合、可能性あり
        if($n_len % $packet_len === 0) {
            $packets = str_split((string)$n, $packet_len);
            $candidate = (int)$packets[0];
            foreach ($packets as $packet) {
                if((int)$packet < $candidate) {
                    $candidate--;
                    break;
                }
            }
            $num_max = max($num_max, str_repeat((string)$candidate, count($packets)));
        }
    }

    echo $num_max . PHP_EOL;
}

