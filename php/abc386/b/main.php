<?php

[$s] = fscanf(STDIN, "%s");



$num_00_count = substr_count($s, '00');
$num_without_00 = str_replace('00', '', $s);

echo $num_00_count + strlen($num_without_00) . PHP_EOL;