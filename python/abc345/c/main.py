import os
import sys
from collections import defaultdict


if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    dicts = defaultdict(int)
    for i in range(len(s)):
        char = s[i]
        dicts[char] += 1

    # print(dicts)

    ans = 0
    is_single_checked = False
    for key0, value0 in dicts.items():
        for key1, value1 in dicts.items():
            if key0 == key1:
                if value0 > 1:
                    if not is_single_checked:
                        ans += 2
                    is_single_checked = True
                # pass
            else:
                ans += value0 * value1

    # print(ans)
    print(ans // 2)


if __name__ == '__main__':
    main()
