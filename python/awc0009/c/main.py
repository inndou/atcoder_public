import bisect
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t, k = map(int, input().split())
    h_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    h_s.sort()
    ans = 0
    # for i in range(n):
    h = h_s[0]
    # print(h_s, h + t + k)
    j = bisect.bisect_right(h_s, h + t + k - 1)
    ans = j
    print(ans)


if __name__ == '__main__':
    main()
