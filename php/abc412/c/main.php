<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $ss = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $s_start = $ss[0];
//    $s_end = $ss[$n - 1];
//    $ss_tmp = array_slice($ss, 1, $n - 2);
    $s_end = $ss[$n - 1];
    $ss_tmp = array_slice($ss, 1, $n - 1);

    sort($ss_tmp);
//    $ss = array_merge([$s_start], $ss_tmp, [$s_end]);
    $ss = array_merge([$s_start], $ss_tmp);


    $cnt = 1; // 最初の1つは必ず選ぶ
    for($j = 0; $j < $n;) {
        $k = $j + 1;
        $has_answer = false;
        while($k < $n && $ss[$j] * 2 >= $ss[$k]) {
            if($ss[$k] >= $s_end) {
                $cnt++;
                break 2; // s_endを超えたら終了
            }
            $k++;
            $has_answer = true;
        }
        if($k === $n) {
            if($ss[$j] * 2 >= $ss[$k - 1]) { // 条件を満たしている
                $cnt++;
                break;
            } else { // 条件を満たしていない
                // そのまま
            }
        }
        if($has_answer === false) {
            echo '-1' . PHP_EOL;
            continue 2;
        }

        $k--; // 条件を見たいしていない場合、一つ戻す
        $j = $k;
        $cnt++;
    }
    echo $cnt . PHP_EOL;
}

