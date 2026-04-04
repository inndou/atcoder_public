import bisect
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    # a_s.sort(key=lambda x: -x)


    ok = 10 ** 15
    ng = -1
    while ok - ng > 1:
        mid = (ng + ok) // 2
        if(calc(mid, a_s) <= k) :
            ok = mid
        else:
            ng = mid

    print(ok)





def calc(m: int, a_s: list[int]) -> int:
    sum = 0
    k = 0
    for a in a_s:
        if a > m:
            return 10 ** 18
        elif sum + a <= m:
            sum += a
        else:
            sum = a
            k += 1
    return k


if __name__ == '__main__':
    main()
