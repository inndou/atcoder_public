import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs: list[dict[int, int]] = [{} for i in range(n)]
    for i in range(m):
        u, v, w = map(int, input().split())
        u -= 1
        v -= 1
        graphs[u][v] = w
    print(graphs)


if __name__ == '__main__':
    main()
