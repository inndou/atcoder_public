import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, l = map(int, input().split())

    # TODO 並び替えは必須
    a_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))

    key_index_as = []
    for i in range(n):
        key_index_as.append([i, a_s[i]])
    key_index_as.sort(key=lambda x: -x[1])
    key_index_bs = []
    for i in range(m):
        key_index_bs.append([i, b_s[i]])
    key_index_bs.sort(key=lambda x: -x[1])

    cds:dict[int, set] = {}
    for _ in range(l):
        c, d = map(int, input().split())
        if c in cds:
            cds[c].add(d)
        else:
            cds[c] = {d}

    ans = -sys.maxsize
    for a_index, a in key_index_as:
        for b_index, b in key_index_bs:
            if (a_index + 1) in cds and (b_index + 1) in cds[a_index + 1]:
                continue

            ans = max(ans, a + b)
            break

    print(ans)


if __name__ == '__main__':
    main()
