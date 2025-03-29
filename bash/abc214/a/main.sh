#!/usr/bin/env bash

read -r n;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if (( n <= 125)); then
  echo '4'
elif (( n <= 211)); then
  echo '6'
else
  echo '8'
fi

