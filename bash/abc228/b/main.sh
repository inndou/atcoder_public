#!/usr/bin/env bash

#read -r n;
read -r n x;
read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

#declare -a rs;
#for(( i = 0; i < n; i++ )); do
#  key=$(("${as[$i]}" - 1))
#  echo $key
#  rs[$key]=$i;
#done;

i=$x
while (( $as[$i] ))

#echo $rs
