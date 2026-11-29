import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = list(map(int, input().split()))
    h_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    h_s.sort()
    b_s.sort()

    h_parts = h_s[:k]
    b_parts = b_s[m - k:]
    # print(h_parts)
    # print(b_parts)

    for i in range(k):
        if h_parts[i] > b_parts[i]:
            print('No')
            return

    print('Yes')


if __name__ == '__main__':
    main()
