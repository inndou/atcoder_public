#!/usr/bin/env bash

read -r n;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

a=$n
#echo "${#a}"
for ((i = 0; i < 4 - "${#n}"; i++)); do
  a="0${a}"
done;
echo $a

