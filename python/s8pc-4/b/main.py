import sys


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    cost_min = sys.maxsize
    for i in range(1 << n):
        one_count = 0
        one_pos = []
        for j in range(n):
            if (i >> j) & 1 == 1:
                one_count += 1
                one_pos.append(j)

        if one_count != k:
            continue

        if one_pos[0] != 0:
            continue

        a_s_copy = a_s[one_pos[0]]
        cost = 0
        for bill_cur_pos in one_pos[1:]:
            bill_cur = a_s[bill_cur_pos]
            if bill_pre >= bill_cur:
                cost += bill_pre - bill_cur + 1
                bill_pre = bill_pre + 1
            else:
                bill_pre = bill_cur

        cost_min = min(cost_min, cost)

    print(cost_min)

if __name__ == '__main__':
    main()
