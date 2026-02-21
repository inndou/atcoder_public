import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    k, m = map(int, input().split())
    l_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    sum = 0
    for i in range(k):
        sum += l_s[i]
    # print(sum)
    print(sum % m)

if __name__ == '__main__':
    main()
