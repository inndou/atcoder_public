import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    h_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    h_s.sort()

    ans = abs(h_s[0]) + abs(h_s[n-1] - h_s[0]) + abs(h_s[n-1])
    print(ans)



if __name__ == '__main__':
    main()
