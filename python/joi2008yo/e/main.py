import sys


def main() -> None:
    # n = int(input())
    r, c = map(int, input().split())
    #a_s = input().split()
    grids = [list(map(int, input().split())) for _ in range(r)]


    ans_max: int = -sys.maxsize
    for i in range(1 << r): # 1024
        sum_by_cs: list[int] = [0] * c
        for j in range(c):
            for k in range(r):
                if ((i >> k) & 1) == 1:
                    sum_by_cs[j] += 1 - grids[k][j]
                else:
                    sum_by_cs[j] += grids[k][j]


        # print(sum_by_cs)
        sum_by_cs_sorted: list[int] = sorted(sum_by_cs)
        ans: int = 0
        for j in range(c):
            if sum_by_cs_sorted[j] <= (r // 2):
                ans += r - sum_by_cs_sorted[j]
            else:
                ans += sum_by_cs_sorted[j]

        ans_max: int = max(ans_max, ans)

    print(ans_max)





if __name__ == '__main__':
    main()
