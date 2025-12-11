import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def pack_node(y: int, x: int, w: int):
    return y * w + x

def unpack_node(node: int, w: int):
    return node // w, node % w



def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    grids = []
    starts = []
    for y in range(n):
        s = input()
        grids.append(s)
        for x in range(n):
            if grids[y][x] == 'P':
                starts.append((y, x))

    y_s = [1, 0, -1, 0]
    x_s = [0, 1, 0, -1]

    start_node0 = pack_node(starts[0][0], starts[0][1], n)
    start_node1 = pack_node(starts[1][0], starts[1][1], n)
    que = deque()
    que.append([start_node0, start_node1])
    dists = [[sys.maxsize] * n ** 2 for _ in range(n ** 2)]
    dists[start_node0][start_node1] = 0

    while len(que) > 0:
        node0, node1 = que.popleft()
        y0, x0 = unpack_node(node0, n)
        y1, x1 = unpack_node(node1, n)
        dist = dists[node0][node1]

        if y0 == y1 and x0 == x1:
            # print(y0, x0)
            print(dist)
            return

        for dir in range(4):
            neighbor_y0 = y0 + y_s[dir]
            neighbor_x0 = x0 + x_s[dir]
            neighbor_y1 = y1 + y_s[dir]
            neighbor_x1 = x1 + x_s[dir]

            # 壁・範囲外のときは元の位置
            if neighbor_y0 < 0 or n <= neighbor_y0 or neighbor_x0 < 0 or n <= neighbor_x0 or grids[neighbor_y0][neighbor_x0] == '#':
                neighbor_y0 = y0
                neighbor_x0 = x0
            if neighbor_y1 < 0 or n <= neighbor_y1 or neighbor_x1 < 0 or n <= neighbor_x1 or grids[neighbor_y1][neighbor_x1] == '#':
                neighbor_y1 = y1
                neighbor_x1 = x1

            neighbor_node0 = pack_node(neighbor_y0, neighbor_x0, n)
            neighbor_node1 = pack_node(neighbor_y1, neighbor_x1, n)

            # 探索済み
            if dists[neighbor_node0][neighbor_node1] != sys.maxsize:
                continue

            dists[neighbor_node0][neighbor_node1] = dist + 1
            que.append([neighbor_node0, neighbor_node1])

    print(-1)

    # print(*grids, sep='\n')

if __name__ == '__main__':
    main()






















