import os
import sys

sys.setrecursionlimit(10**6)

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")



def main() -> None:
    n = int(input())
    u = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    parms: list[tuple[int, int]] = [(-1, -1) for i in range(n)]
    parms[0] = (u, -1)

    graphs: list[list[int]] = [[] for i in range(n)]
    for i in range(1, n):
        p, u = map(int, input().split())
        p -= 1
        graphs[p].append(i)
        parms[i] = (u, -1)

    dists: list[int] = [-1 for _ in range(n)]
    # print(parms)

    dfs(0, parms, dists, graphs)

    if parms[0][1] < 1:
        print(-1)
    else:
        parms[0] = (1, 1)
        ans = 0
        for i in range(n):
            ans += min(parms[i])

        print(ans)

    # print(parms)



def dfs(node: int, parms, dists, graphs) -> int:
    u_min = parms[node][0]
    for neighbor_node in graphs[node]:
        if dists[neighbor_node] >= 0:
            continue

        u_min = min(u_min, dfs(neighbor_node, parms, dists, graphs))
        dists[neighbor_node] = 1

    parms[node] = (parms[node][0], u_min)
    return  u_min






if __name__ == '__main__':
    main()
