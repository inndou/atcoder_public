import os
import sys


if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

def bisect_left(num: int, target: int, a: int, x: int, y: int):
    ok = -1
    ng = num
    while ng - ok > 1:
        mid = (ok + ng) // 2
        if mid * y + (a - mid) * x < target:
            ok = mid
        else:
            ng = mid

    return ok + 1

def main() -> None:
    # n = int(input())
    n, x, y = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_min = min(a_s)
    weight = a_min * y
    # print(weight)

    ans = 0
    for a in a_s:
        y_num = bisect_left(10 ** 9 + 1, weight, a, x, y)
        x_num = a - y_num
        if x * x_num + y * y_num == weight:
            ans += y_num
        else:
            print(-1)
            return

    print(ans)

if __name__ == '__main__':
    main()
