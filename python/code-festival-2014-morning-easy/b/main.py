
n = int(input())


if ((n - 1) // 20) % 2 == 0:
    if (n % 20) == 0:
        print(20)
    else:
        print(n % 20)
else:
    if (n % 20) == 0:
        print(1)
    else:
        print(20 - (n % 20) + 1)


