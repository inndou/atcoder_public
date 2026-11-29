import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, w = map(int, input().split())
    l_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    step = 1
    rest = w
    for l in l_s:
        if rest == w:
            rest -= l
        elif rest >= l + 1:
            rest -= l + 1
        else:
            step += 1
            rest = w - l
    print(step)



if __name__ == '__main__':
    main()










