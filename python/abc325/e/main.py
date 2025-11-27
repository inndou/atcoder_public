import heapq
import os
import sys
from operator import itemgetter

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, a, b, c = map(int, input().split())

    graphs: list[list[int]] = [[] for _ in range(n)]
    for y in range(n):
        d_s = list(map(int, input().split()))
        graphs[y] = d_s

    que = []
    heapq.heapify(que)
    heapq.heappush(que, (0, {'node': 0, 'is_train': 0}))
    dists = [[sys.maxsize for _ in range(2)] for _ in range(n)] # is_train
    dists[0][0] = 0
    visiteds = [[False for _ in range(2)] for _ in range(n)]

    while len(que) > 0:
        _, nodeIsTrain = heapq.heappop(que)
        node, is_train = itemgetter('node', 'is_train')(nodeIsTrain)
        dist = dists[node][is_train]

        if visiteds[node][is_train]:
            continue
        visiteds[node][is_train] = True

        for neighborNode in range(n):
            if node == neighborNode:
                continue

            # 距離
            dist_cur_with_train = dist + graphs[node][neighborNode] + b
            dist_cur_without_train = dist + graphs[node][neighborNode]

            if is_train:
                is_train_cur = True
                if dists[neighborNode][is_train_cur] > dist_cur_with_train:
                    heapq.heappush(que, (dist_cur_with_train, {'node': neighborNode, 'is_train': is_train_cur}))
                    dists[neighborNode][True] = dist_cur_with_train
            else:
                # 電車に乗らない
                is_train_cur = False
                if dists[neighborNode][is_train_cur] > dist_cur_without_train:
                    heapq.heappush(que, (dist_cur_without_train, {'node': neighborNode, 'is_train': is_train_cur}))
                    dists[neighborNode][False] = dist_cur_without_train
                # 電車に乗る
                is_train_cur = True
                if dists[neighborNode][is_train_cur] > dist_cur_with_train:
                    heapq.heappush(que, (dist_cur_with_train, {'node': neighborNode, 'is_train': is_train_cur}))
                    dists[neighborNode][False] = dist_cur_with_train


    print(max(dists[n - 1][True], dists[n - 1][False]))

if __name__ == '__main__':
    main()














