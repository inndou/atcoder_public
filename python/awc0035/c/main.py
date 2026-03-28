import os
import queue
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    graphs: list[list[int]] = [[] for _ in range(n)]
    in_degrees = [0] * n
    for i in range(m):
        u, v = map(int, input().split())
        graphs[u - 1].append(v - 1)
        in_degrees[v - 1] += 1

    # print(graphs)
    # print(in_degrees)

    que: queue.Queue[int] = queue.Queue()
    visiteds = [False] * n
    overloads = [False] * n
    for node, degree in enumerate(in_degrees):
        if degree == 0:
            que.put(node)
            visiteds[node] = True

    while not que.empty():
        node = que.get()

        # overload
        if in_degrees[node] > t_s[node]:
            for neighbor_node in graphs[node]:
                in_degrees[neighbor_node] += 1
            overloads[node] = True
            visiteds = [False] * n

        for neighbor_node in graphs[node]:
            if visiteds[neighbor_node]:
                continue
            if overloads[neighbor_node]:
                continue

            visiteds[neighbor_node] = True
            que.put(neighbor_node)

    anss = []
    for node, is_overload in enumerate(overloads):
        if is_overload:
            anss.append(node + 1)

    if len(anss) == 0:
        print(-1)
    else:
        print(*anss)
    # print(list(filter(lambda x: x, overloads)))




if __name__ == '__main__':
    main()
