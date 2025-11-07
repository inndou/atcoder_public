import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    for i in range(n - 2):
        # print(s[i:i + 3])
        if s[i:i + 3] == 'ABC':
            print(i + 1)
            return

    print(-1)


if __name__ == '__main__':
    main()
