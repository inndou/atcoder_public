import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, s, t = map(int, input().split())
    d_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    d_s.sort()

    skill = s
    for i in range(n):
        d = d_s[i]
        if d <= skill:
            skill += d
        else:
            break

    if skill >= t:
        print('Yes')
    else:
        print('No')



if __name__ == '__main__':
    main()
