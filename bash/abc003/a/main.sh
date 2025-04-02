#!/usr/bin/env bash
read n

sum=0
for i in $(seq 1 $n); do
  sum=$(($i * 10000 + $sum))
done;

echo $(($sum / $n))
