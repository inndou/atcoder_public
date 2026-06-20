import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, w = map(int, input().split())
    v_s = list(map(int, input().split()))
    # a_s = [input().split() for _ in range(n)]

    st = w
    for v in v_s:
        if v <= st:
            st += v

    print(st)


if __name__ == '__main__':
    main()
