import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_s.sort()
    cnt = 0
    ans = 0
    a_pre = -sys.maxsize
    for i in range(n):
        a_cur = a_s[i]
        if a_cur - a_pre <= k:
            cnt += 1
        else:
            ans += cnt // 2
            cnt = 1
        a_pre = a_cur

    ans += cnt // 2
    print(ans)

if __name__ == '__main__':
    main()
