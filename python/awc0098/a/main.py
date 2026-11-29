import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, d = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    ans = -sys.maxsize
    for i in range(n):
        a_s = list(map(int, input().split()))
        a_sum = 0
        for j in range(d):
            a = a_s[j]
            a_sum += abs(a - t_s[i])
        ans = max(ans, a_sum)
    print(ans)


if __name__ == '__main__':
    main()
