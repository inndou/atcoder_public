<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$ans = 0;
$nest_nums = array_fill(0, $n, 1);
$hato_poss = range(0, $n - 1);
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));

    if($queries[0] == 1) {
        // + - の処理
        $hato = $queries[1] - 1;
        $from_pos = $hato_poss[$hato];
        $to_pos = $queries[2] - 1;
        $from_num = $nest_nums[$from_pos];
        $to_num = $nest_nums[$to_pos];
        $nest_nums[$to_pos] ++;
        $nest_nums[$from_pos] --;
        $hato_poss[$hato] = $to_pos;
        if($to_num == 1) {
            $ans += 1;
        }
        if($from_num == 2) {
            $ans -= 1;
        }
    } else if($queries[0] == 2) {
        echo $ans . PHP_EOL;
    }
}




