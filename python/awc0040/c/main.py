import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    x_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    x_s.sort()

    j = 0
    ans = 0
    for i in range(len(x_s)):
        while j < n and x_s[j] - x_s[i] <= k:
            j += 1

        if j > i:
            ans = max(ans, j - i)
        else:
            j += 1
    print(ans)
    # print(x_s)

if __name__ == '__main__':
    main()
