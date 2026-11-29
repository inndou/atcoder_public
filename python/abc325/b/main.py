import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())

    imos = [0] * 48
    for i in range(n):
        w, x = map(int, input().split())
        imos[9 + x] += w
        imos[18 + x] -= w
        # print(imos)

    dists = [0] * 24
    value = 0
    for i in range(48):
        value += imos[i]
        reminder = i % 24
        # print(reminder, value)
        dists[reminder] += value

    # print(dists)

    ans = -sys.maxsize
    for i in range(24):
        ans = max(ans, dists[i])

    print(ans)

    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

if __name__ == '__main__':
    main()
