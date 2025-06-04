#!/usr/bin/env bash

#read -r n;
read -r s t x;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if(( s < t)); then
  if(( s <= x && x < t )); then
    echo 'Yes';
    exit;
  fi
elif(( t < s )); then
  if(( x < t || s <= x )); then
    echo 'Yes';
    exit;
  fi
fi
echo 'No';
