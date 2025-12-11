import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    n_bin = format(n - 1, 'b')
    m = len(n_bin)
    juice_bins = [''] * m
    human_bins = [''] * n
    for i in range(n):
        human_bin = format(i, 'b').rjust(m, '0')
        human_bins[i] = human_bin
        for j in range(m):
            juice_bins[j] += human_bin[m - j - 1]

    print(m)
    for i in range(m):
        outputs = []
        for j in range(n):
            if juice_bins[i][j] == '1':
                outputs.append(j + 1)

        print(len(outputs), end=' ')
        print(*outputs)

    s = input()[::-1]
    # print(human_bins)
    print(human_bins.index(s) + 1)



if __name__ == '__main__':
    main()
