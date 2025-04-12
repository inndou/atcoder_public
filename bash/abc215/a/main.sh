#!/usr/bin/env bash

read -r s;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if [[ $s == 'Hello,World!' ]]; then
  echo 'AC';
else
  echo 'WA';
fi;