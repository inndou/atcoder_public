import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    tss:list[list[int]] = []
    for _ in range(n):
        t, x = map(int, input().split())
        tss.append([t, x])


    enemies: dict[int, int] = {}
    anss = []
    for t, x in tss[::-1]:
        # print(t, x)
        #
        if t == 1: # ポーション発見
            if x in enemies:
                if enemies[x] == 0:
                    anss.append(0)
                else:
                    enemies[x] -= 1
                    anss.append(1)
            else:
                anss.append(0)
        else: # 敵発見
            if x in enemies:
                enemies[x] += 1
            else:
                enemies[x] = 1

    if sum(enemies.values()) > 0:
        print(-1)
        # print(sum(enemies))
    else:
        portions: dict[int, int] = {}
        portion = 0
        portion_max = 0
        i = 0
        ans_revs =  anss[::-1]
        for t, x in tss:
            if t == 1:  # ポーション発見
                if ans_revs[i] == 1:
                    if x in portions:
                        portions[x] += 1
                    else:
                        portions[x] = 1

                    portion += 1
                    portion_max = max(portion_max, portion)

                i += 1
            else:  # 敵発見
                portions[x] -= 1
                portion -= 1


        print(portion_max)
        print(*anss[::-1])

if __name__ == '__main__':
    main()
