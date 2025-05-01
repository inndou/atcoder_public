#!/usr/bin/env bash

read -r k;
read -r a b;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;


ans1=0
for((i=0; i<"${#a}"; i++)); do
  ans1=$(($ans1 * k + ${a:i:1} % k))
done

ans2=0
for((i=0; i<"${#b}"; i++)); do
  ans2=$(($ans2 * k + ${b:i:1} % k))
done

echo $(( ans1 * ans2))