import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")



def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ok = 0
    ng = 10 ** 30 + 1
    while (ng - ok) > 1:
        mid = (ok + ng) // 2
        if calc(mid, n, m) < k:
            ok = mid
        else:
            ng = mid

    print(ng)
    # print((n * m / gcd(n, m)))




def gcd(x: int, y: int):
    if y == 0:
        return x
    return gcd(y, x % y)

def calc(x: int, n: int, m: int) -> int:
    lcm = n * m // gcd(n, m)
    return (x // n) + (x // m) - (x // lcm) * 2


if __name__ == '__main__':
    main()


