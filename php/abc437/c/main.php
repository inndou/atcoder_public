<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
//    $power_sum = 0;
    $queue = new SplPriorityQueue();
    $weight_sum = 0;
    [$n] = fscanf(STDIN, "%d");
    for ($j = 0; $j < $n; $j++) {
        [$weight, $power] = fscanf(STDIN, "%d %d");
        $weight_sum += $weight;
//        $power_sum += $power;
        $queue->insert([$weight, $power], ($weight + $power));
    }

    // 全部載せる
    $power_sum = 0;
    $ans = 0;
    while ($queue->isEmpty() === false) {
        [$weight, $power] = $queue->extract(); // ソリに切り替え
        $power_sum += $power;
        $weight_sum -= $weight;
        $ans++;
        if($power_sum >= $weight_sum){
            break;
        }
    }
    echo $n - $ans . PHP_EOL;
}





//// TODO DPの場合、TLE
//for($i = 0; $i < $t; $i++){
//    [$n] = fscanf(STDIN, "%d");
//    $dps = array_fill(0, $n + 1, []);
//    $dps[0][0] = 0;
//    for($j = 0; $j < $n; $j++) {
//        [$weight_cur, $power_cur] = fscanf(STDIN, "%d %d");
//        foreach($dps[$j] as $power_weight_pre => $num) {
//            // ソリに追加あり
//            if(isset($dps[$j + 1][$power_weight_pre - $weight_cur]) === true) {
//                $dps[$j + 1][$power_weight_pre - $weight_cur]
//                    = max($dps[$j + 1][$power_weight_pre - $weight_cur], $dps[$j][$power_weight_pre] + 1);
//            } else {
//                $dps[$j + 1][$power_weight_pre - $weight_cur]
//                    = $dps[$j][$power_weight_pre] + 1;
//            }
//            // ソリに追加なし
//            if(isset($dps[$j + 1][$power_weight_pre + $power_cur]) === true) {
//                $dps[$j + 1][$power_weight_pre + $power_cur]
//                    = max($dps[$j + 1][$power_weight_pre + $power_cur], $dps[$j][$power_weight_pre]);
//            } else {
//                $dps[$j + 1][$power_weight_pre + $power_cur]
//                    = $dps[$j][$power_weight_pre];
//            }
//        }
//    }
//    $ans = PHP_INT_MIN;
//    foreach ($dps[$n] as $power_weight => $num) {
//        if($power_weight < 0) continue;
//        $ans = max($ans, $num);
//    }
//    echo $ans . PHP_EOL;
//}


// TODO 最初に全部のトナカイにソリを引かせる(P >= Wの値をシミュ)。右に1頭動かすたびに何が起きるかを観察
