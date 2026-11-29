import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    p_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    num = 0
    for i in range(n):
        num = p_s[num] - 1
        if num == n - 1:
            break

    print(i + 2)

if __name__ == '__main__':
    main()
