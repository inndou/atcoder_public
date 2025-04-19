#!/usr/bin/env bash

read -r n;
#n=3;
#read -r n m;
#read -r -a as
as=();
#while read -r line; do
#	as+=("$line");
#done;

declare -A sts
for ((i = 0; i < n; i++)); do
  read -r st
  if [[ -v sts["${st}"] ]]; then
    echo 'Yes';
    exit
  else
    sts["${st}"]=1
  fi
done;

echo 'No';
