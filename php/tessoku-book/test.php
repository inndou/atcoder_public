<?php

echo 'test' . PHP_EOL;
use Ds\Set;

$set = new Set();
$set->add(1);
echo $set->contains(1) . PHP_EOL;
echo $set->contains(2) . PHP_EOL;
