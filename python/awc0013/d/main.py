import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    a_s = [list(map(int, input().split())) for _ in range(n)]

    horizontal_values = [[] for _ in range(m)]
    for i in range(n):
        for j in range(m):
            horizontal_values[j].append(a_s[i][j])

    sum = 0
    for i in range(m):
        horizontal_values[i].sort()
        for j in range(n):
            a = horizontal_values[i][j]
            sum += -a * (n - j - 1)
            sum += a * j

    print(sum)


if __name__ == '__main__':
    main()
