<?php

[$k] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");

// $sと$tが同じ
if($s === $t) {
    echo 'Yes' . PHP_EOL;
    exit;
}

// $sに一文字追加
if(strlen($s) + 1 === strlen($t)) {
    $j = 0;
    $arrange_count = 0;
    for ($i = 0; $i < strlen($s); $i++) {
        $s_char = $s[$i];
        $t_char = $t[$j];

        if ($s_char !== $t_char) {
            $j++;
            $arrange_count++;
            if($arrange_count > 1) {
                break;
            }
        }
        $j++;
    }

    if($arrange_count <= 1) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

// $sを一文字削除
if(strlen($s) - 1 === strlen($t)) {
    $j = 0;
    $arrange_count = 0;
    for ($i = 0; $i < strlen($t); $i++) {
        $s_char = $s[$j];
        $t_char = $t[$i];

        if ($s_char !== $t_char) {
            $j++;
            $arrange_count++;
            if($arrange_count > 1) {
                break;
            }
        }
        $j++;
    }

    if($arrange_count <= 1) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

// $sの一文字を変更
if(strlen($s) === strlen($t)) {
    $arrange_count = 0;
    for ($i = 0; $i < strlen($s); $i++) {
        $s_char = $s[$i];
        $t_char = $t[$i];

        if ($s_char !== $t_char) {
            $arrange_count++;
            if($arrange_count > 1) {
                break;
            }
        }
    }

    if($arrange_count <= 1) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

echo 'No' . PHP_EOL;
