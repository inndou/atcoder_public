<?php

[$n] = fscanf(STDIN, "%d");
$abs = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $b--;
    $abs[$i] = [$a, $b];

}
[$m] = fscanf(STDIN, "%d");
$length_pos_chars = [];
$ss = [];
for($i = 0; $i < $m; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $s_len = strlen($s);
    $length_pos_chars[$s_len] ??= [];
    for($j = 0; $j < $s_len; $j++) {
//         $length_pos_chars[$s_len][$j] ??= [];
        $length_pos_chars[$s_len][$j][$s[$j]] = true;
    }
    $ss[$i] = $s;
}

for($i = 0; $i < $m; $i++) {
    $s = $ss[$i];
    $s_len = strlen($s);

    if($s_len !== $n) {
        echo 'No' . PHP_EOL;
        continue;
    }

    for($j = 0; $j < $s_len; $j++) {
        [$a, $b] = $abs[$j];
        if (isset($length_pos_chars[$a][$b][$s[$j]]) === false) {
            echo 'No' . PHP_EOL;
            continue 2;
        }
    }
    echo 'Yes' . PHP_EOL;
}


//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

