#!/usr/bin/env bash

read -r x;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

#printf '%.0f' $x
#echo ''

prefix=${x%%.*}
suffix=${x#*.}

if (( "${suffix:0:1}" >= 5 )); then
  (( prefix++ ))
fi

echo $prefix
