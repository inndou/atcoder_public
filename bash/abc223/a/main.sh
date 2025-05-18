#!/usr/bin/env bash

read -r n;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if ((n ==0)); then
  echo 'No'
  exit
fi

if (( n % 100 == 0 )); then
  echo 'Yes'
else
  echo 'No'
fi



