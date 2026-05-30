import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    r_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(m):
        f, s = map(int, input().split())
        f -= 1
        if r_s[f] >= s:
            r_s[f] -= s
            ans += 1

    print(ans)



if __name__ == '__main__':
    main()
