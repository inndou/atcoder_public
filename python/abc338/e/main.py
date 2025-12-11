import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    poss = {}
    for i in range(n):
        a, b = map(int, input().split())
        a -= 1; b -= 1
        if a > b: # b - big
            a, b = b, a

        poss[a] = -1
        poss[b] = a

    # print(poss)
    # list(poss.items()).sort(key=lambda x: x[0])
    poss = dict(sorted(poss.items(), key=lambda x: x[0]))
    # print(poss)

    stacks = []
    for pos, pair_pos in poss.items():
        if len(stacks) != 0 and stacks[len(stacks) - 1][0] == pair_pos: # ペアあり
            stacks.pop()
        else: # ペアなし
            stacks.append((pos, pair_pos))
        # print(stacks)

    if len(stacks) == 0:
        print('No')
    else:
        print('Yes')

if __name__ == '__main__':
    main()
