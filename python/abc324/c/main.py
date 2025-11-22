import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = input().split()

    anss = []
    for i in range(int(n)):
        s = input()
        # print(s)
        # 3パターン同時にやると複雑
        if(len(s) == len(t)):
            # tと同じ, 1文字入れ替え
            is_match = True
            diff_cnt = 0
            for j in range(len(t)):
                if(s[j] != t[j]):
                    diff_cnt += 1
                    if diff_cnt > 1:
                        is_match = False
                        break

            if is_match:
                anss.append(i + 1)

        if len(s) + 1 == len(t):
            # tが1文字多い
            is_match = True
            k = 0
            diff_cnt = 0
            for j in range(len(t)):
                if(k < len(s) and s[k] == t[j]):
                    k += 1
                else:
                    diff_cnt += 1
                    if diff_cnt > 1:
                        is_match = False
                        break

            if is_match:
                anss.append(i + 1)

        if len(s) == len(t) + 1:
            # sが1文字多い
            is_match = True
            k = 0
            diff_cnt = 0
            for j in range(len(s)):
                if(k < len(t) and s[j] == t[k]):
                    k += 1
                else:
                    diff_cnt += 1
                    if diff_cnt > 1:
                        is_match = False
                        break

            if is_match:
                anss.append(i + 1)

    print(len(anss))
    print(*anss)








    # a_s = input().split()
    # a_s = [input().split() for _ in range(n)]

if __name__ == '__main__':
    main()
