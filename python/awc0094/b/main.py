import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_sum = sum(a_s[:k])
    # print(sum)
    a_max = -sys.maxsize
    a_min = sys.maxsize
    for i in range(n - k + 1):
        # print(a_sum)
        a_max = max(a_max, a_sum)
        a_min = min(a_min, a_sum)
        if i != n - k:
            start = a_s[i]
            end = a_s[i + k]
            # print(start, end)
            a_sum += end - start
    print(a_max - a_min)


if __name__ == '__main__':
    main()
