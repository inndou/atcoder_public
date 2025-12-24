<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$txs = [];
for($i = 0; $i < $n; ++$i) {
    [$t, $x] = fscanf(STDIN, "%d %d");
    $x--;
    $txs[] =[$t, $x];
}

$txs = array_reverse($txs);

$dists = array_fill(0, $n, 0);
$actions = [];
for($i = 0; $i < $n; ++$i) {
    [$t, $x] = $txs[$i];

    if($t === 1) { // ポーションの発見
        if($dists[$x] < 0) {
            // ボーションを拾う
            $dists[$x]++;
            $actions[] = 1;
        } else {
            $actions[] = 0;
        }
    } else {
        $dists[$x]--;
    }
}

// 判定
foreach ($dists as $value) {
    if ($value < 0) {
        echo -1 . PHP_EOL;
        exit;
    }
}

$actions = array_reverse($actions);
$txs = array_reverse($txs);
$ans = 0;
$portion = 0;
$j = 0;
for($i = 0; $i < $n; ++$i) {
    [$t, $x] = $txs[$i];

    if ($t === 1) { // ポーションの発見
        if($actions[$j] === 1) {
            $portion++;
            $ans = max($ans, $portion);
        }
        $j++;
    } else {
        $portion--;
    }
}

echo $ans . PHP_EOL;
echo implode(' ', $actions) . PHP_EOL;







//// 逆からやればok?
//
//$enemie_id_cnts = array_fill(0, $n, 0);
//$possess_potion_id_cnts = array_fill(0, $n, 0);
//$used_potion_id_cnts = array_fill(0, $n, 0);
//$actions = [];
//for($i = $n - 1; $i >= 0; --$i) {
//    [$t, $x] = $txs[$i];
//    if($t === 1) {
//        $possess_potion_id_cnts[$x]++;
//        if($enemie_id_cnts[$x] >= 1 && $possess_potion_id_cnts[$x] >= 1) {
//            $enemie_id_cnts[$x]--;
//            $possess_potion_id_cnts[$x]--;
//            $used_potion_id_cnts[$x]++;
//            $actions[] = 1;
//        } else {
//            $actions[] = 0;
//        }
//    } else {
//        $enemie_id_cnts[$x]++;
//    }
//}
//
//for($i = 0; $i < $n; ++$i) {
//    if($enemie_id_cnts[$i] >= 1) {
//        echo '-1' . PHP_EOL;
//        exit;
//    }
//}
//
//$ans = 0;
//$ans_max = 0;
//$action_cnt = 0;
//$actions = array_reverse($actions);
//for($i = 0; $i < $n; ++$i) {
//    [$t, $x] = $txs[$i];
//    if($t === 1) {
//        if($actions[$action_cnt] === 1) {
//            $ans++;
//            $ans_max = max($ans_max, $ans);
//        }
//        $action_cnt++;
//    } else {
//        $ans--;
//    }
//}
//
//echo $ans_max . PHP_EOL;
//echo implode(' ', $actions) . PHP_EOL;
//
//// TODO 20250905 末尾からの貪欲でokだったが、$actionsを逆のするのを忘れるなどの些細なミス
