<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_plus_0_length_reminder_alls = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    for($j = 0; $j <= 10; $j++) { // 10 桁
        $a_plus_0_length_reminder_alls[$i][$j] = gmp_intval(gmp_mod(gmp_mul($a, (10 ** $j)), $m)); // TODO overflow
    }
}

$a_length_counts = array_fill(0, 11, 0);
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $a_length_counts[strlen($a)]++;
}


$ans = 0;
for($i = 0; $i < $n; $i++) {
    $a_plus_0_length_reminders = $a_plus_0_length_reminder_alls[$i];
//    $a_length = strlen($as[$i]);
    $a = $as[$i];
    for($j = 0; $j <= 10; $j++) {
        if(($a_plus_0_length_reminders[$j] + $a) % $m === 0) {
            $ans += $a_length_counts[$j];
        }
    }
}

echo $ans . PHP_EOL;

