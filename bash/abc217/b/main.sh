#!/usr/bin/env bash

read -r s1;
read -r s2;
read -r s3;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

declare -A ss
ss[ARC]=0
ss[AGC]=0
ss[AHC]=0
ss[ABC]=0

ss["$s1"]=1
ss["$s2"]=1
ss["$s3"]=1

#for i in "${!ss[@]}"; do
#    echo "${i}"
#    echo "${ss[$i]}"
#done

for i in "${!ss[@]}"; do
  if [[ "${ss[$i]}" -eq 0 ]]; then
    echo "${i}"
#    exit
  fi
done


