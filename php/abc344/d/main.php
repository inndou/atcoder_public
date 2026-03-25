<?php

// TODO little bit slow

[$t] = fscanf(STDIN, "%s");
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$s_maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$ass = explode(' ', $stdin);
    $a = $ass[0];
    $ss_tmp = array_slice($ass, 1, $a);
    $s_maps[] = $ss_tmp;
}

$dps = array_fill(0, $n + 1, []);
$dps[0][''] = 0;
for($i = 1; $i < $n + 1; $i++) {
    $s_curs = $s_maps[$i - 1];
    foreach ($dps[$i - 1] as $s_pre => $cnt_pre){
        foreach ($s_curs as $s_cur) {
            // 足きり
            if (str_starts_with($t, $s_pre . $s_cur) === true) {
                if (isset($dps[$i][$s_pre . $s_cur])) {
                    // 使用
                    $dps[$i][$s_pre . $s_cur] = min($dps[$i][$s_pre . $s_cur], $cnt_pre + 1);
                } else {
                    // 使用
                    $dps[$i][$s_pre . $s_cur] = $cnt_pre + 1;
                }
            }
            if(isset($dps[$i][$s_pre])){
                // 未使用
                $dps[$i][$s_pre] = min($dps[$i][$s_pre], $cnt_pre);
            } else {
                // 未使用
                $dps[$i][$s_pre] = $cnt_pre;
            }
        }
    }
}

if(isset($dps[$n][$t])){
    echo $dps[$n][$t] . PHP_EOL;
} else {
    echo -1 . PHP_EOL;
}



// TODO 20260103 dps[i][j] = dps[i - 1][j]のような直接代入は基本的にはない
//