import heapq
import sys

def dijkstra_wrong(n, graphs, start_node):
    # 元のコードのロジック
    que = [(0, start_node)] # (node, dist) 
    visited = [False] * n
    dists = [sys.maxsize] * n
    dists[start_node] = 0

    while len(que) > 0:
        node, dist = heapq.heappop(que) # node が第1要素なので、ノード番号順にポップされる

        if visited[node]:
            continue
        visited[node] = True

        for neighbor_node, neighbor_dist in graphs[node]:
            if dist + neighbor_dist >= dists[neighbor_node]:
                continue

            dists[neighbor_node] = dist + neighbor_dist
            heapq.heappush(que, (neighbor_node, dist + neighbor_dist))
    
    return dists

def main():
    # ノード数3、エッジ 0-1 (10), 0-2 (1), 2-1 (1)
    # 0から1への最短距離は 0 -> 2 -> 1 で 2。
    # しかし、ノード番号順にポップされると、0の次に1がポップされる可能性がある。
    n = 3
    graphs = [[] for _ in range(n)]
    graphs[0].append((1, 10))
    graphs[1].append((0, 10))
    graphs[0].append((2, 1))
    graphs[2].append((0, 1))
    graphs[2].append((1, 1))
    graphs[1].append((2, 1))

    dists = dijkstra_wrong(n, graphs, 0)
    print(f"Result: {dists}")
    print(f"Shortest path to 1 should be 2, got {dists[1]}")

if __name__ == "__main__":
    main()
