import os
import queue
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n, d, s, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    xys: dict[int, list[int]] = {}
    for i in range(n):
        x, y = map(int, input().split())
        xys[i] = [x, y]

    # gridsを作成した場合、visitedsの管理が多くなる
    xy_tmps = xys.copy()

    que:queue.Queue[int] = queue.Queue()
    que.put(s - 1)
    dists: list[int] = [-1] * n
    dists[s - 1] = 0

    while not que.empty():
        node = que.get()
        [x, y] = xys[node]
        dist = dists[node]

        neighbor_node_to_dels = []
        for neighbor_node, [neighbor_x, neighbor_y] in xy_tmps.items():
            neighbor_dist = (x - neighbor_x) ** 2 + (y - neighbor_y) ** 2

            # 距離
            if neighbor_dist > d ** 2:
                continue

            neighbor_node_to_dels.append(neighbor_node)

            dists[neighbor_node] = dist + 1
            que.put(neighbor_node)

        for neighbor_node in neighbor_node_to_dels:
            del xy_tmps[neighbor_node]

    print(dists[t - 1])



if __name__ == '__main__':
    main()
