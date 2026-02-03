<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++)  {
    [$n] = fscanf(STDIN, "%d");
    $rs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    print_r($rs);

    $ans = 0;
    // order
    for($j = 0; $j < $n - 1; $j++) {
        $r_cur = $rs[$j];
        $r_next = $rs[$j + 1];
        if($r_next > $r_cur + 1) {
            $rs[$j + 1] = $r_cur + 1;
            $ans += $r_next - ($r_cur + 1);
        }
    }
//    print_r($rs);

    // reverse order
    for($j = $n - 1; $j >= 1; $j--) {
        $r_cur = $rs[$j];
        $r_next = $rs[$j - 1];
        if($r_next > $r_cur + 1) {
            $rs[$j - 1] = $r_cur + 1;
            $ans += $r_next - ($r_cur + 1);
        }
    }

//    print_r($rs);
    echo $ans . PHP_EOL;
}




// TODO 20260201 左右から+1以内に収まるように1つずつ更新する
//   - 上から行う方法もある模様
