import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    dist_forwards = [0] * (n + 1)
    dist_backwords = [0] * (n + 1)

    for i in range(1, n + 1):
        dist_forwards[i] = min(dist_forwards[i - 1] + 1, a_s[i - 1])

    for i in range(0, n)[::-1]:
        dist_backwords[i] = min(dist_backwords[i + 1] + 1, a_s[i])

    # print(dist_forwards)
    # print(dist_backwords)

    ans = 0
    for i in range(n):
        height = min(dist_forwards[i + 1], dist_backwords[i])
        ans = max(ans, height)

    print(ans)


if __name__ == '__main__':
    main()
