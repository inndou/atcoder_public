#!/user/bin/env bash

read -r n

if [ "$n" == A ]; then
  echo 1
elif [ "$n" == B ]; then
  echo 2
elif [ "$n" == C ]; then
  echo 3
elif [ "$n" == D ]; then
  echo 4
elif [ "$n" == E ]; then
  echo 5
fi
