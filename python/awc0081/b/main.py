import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for _ in range(n):
        d, v = map(int, input().split())
        if d == 0:
            ans += v

    print(ans)



if __name__ == '__main__':
    main()
