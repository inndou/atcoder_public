import os
import sys
import math

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    p_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    p_s.sort(key=lambda x: -x)
    print(*p_s)
    cums = [0] * (n + 1)
    cum_divisors = [0] * (n + 1)
    print(*cums)
    base = 1
    for i in range(1, n + 1):
        cums[i] = cums[i - 1] + p_s[i - 1] * 0.9 ** (i - 1)
        cum_divisors[i] = cum_divisors[i - 1] + base
        base *= 0.9

    print(*cums)
    print(*cum_divisors)

    ans = -sys.maxsize
    for i in range(1, n + 1):
        a = cums[i]
        b = cum_divisors[i]
        c = 1200 / math.sqrt(i)
        ans = (a / b) - c
        print(a, b, c, ans)
        # pass

    print(ans)



if __name__ == '__main__':
    main()
