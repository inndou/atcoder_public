
read n

if [ $((n % 3)) -eq 0 ] || [ "$n" =~ '3' ]; then
  echo YES
else
  echo NO
fi

