import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, w, k = map(int, input().split())
    imos = [0 for _ in range(n + 1)]
    for i in range(k):
        l = int(input())
        imos[l - 1] += 1
        imos[l + w - 1] -= 1

    # print(imos)
    cums = [0 for _ in range(n + 1)]
    for i in range(1, n + 1):
        cums[i] = cums[i - 1] + imos[i - 1]

    print(*(cums[1:]))




if __name__ == '__main__':
    main()
