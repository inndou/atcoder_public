import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, d = map(int, input().split())
    p_s = list(map(int, input().split()))
    w_s = list(map(int, input().split()))

    mod = 998244353

    p_mul = 1
    for i in range(n):
        p_mul = (p_mul * p_s[i]) % mod

    w_sum = 0
    for i in range(d):
        w_sum = (w_sum + w_s[i]) % mod

    s = sum(p_s)

    # wn_sum = (w_sum * n) % mod

    # ans = (w_sum ** n * p_mul) / (s ** n)
    ans = (((
             pow(w_sum, n, mod) * pow(pow(s, n, mod), mod - 2, mod)
          ) % mod) * p_mul) % mod
    # # ans = (pow(w_sum, n, mod) / pow(s, 2, mod) * p_mul)
    print(ans)



if __name__ == '__main__':
    main()
