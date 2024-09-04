
read n

value=$(echo "scale=1;$n / 2" | bs)
echo $value