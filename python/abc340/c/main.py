import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

dps = {}

def calc(value: int)-> int:
    # メモ化再帰
    if value in dps:
        return dps[value]

    if value == 1:
        return 0

    value0 = value // 2
    cost0 = calc(value0)
    value1 = -(-value // 2)
    cost1 = calc(value1)

    dps[value] = cost0 + cost1 + value

    return cost0 + cost1 + value



def main() -> None:
    n = int(input())

    print(calc(n))



    # TODO スライム問題よりでかなりいい解法
    # que = []
    # heapq.heappush(que, (-n, (n, 1)))
    #
    # ans = 0
    # while len(que) > 0:
    #     _, priority_cnt = heapq.heappop(que)
    #     priority, cnt = priority_cnt
    #     while len(que) > 0 and que[0][1][0] == priority:
    #         _, priority_cnt_tmp = heapq.heappop(que)
    #         _, cnt_tmp = priority_cnt_tmp
    #         cnt += cnt_tmp
    #
    #     if priority == 1:
    #         continue
    #
    #     ans += priority * cnt
    #     priority0 = priority // 2
    #     heapq.heappush(que, (-priority0, (priority0, cnt)))
    #     priority1 = -((-priority) // 2)
    #     heapq.heappush(que, (-priority1, (priority1, cnt)))
    #
    # print(ans)


if __name__ == '__main__':
    main()


