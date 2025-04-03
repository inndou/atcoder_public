
# h, w = map(int, input().split())
h, w = map(int, input().split())
maps = [list(input().strip()) for _ in range(h)]

ys = [1, 0, -1, 0]
xs = [0, -1, 0, 1]

total_visited = [[False for _ in range(w)] for _ in range(h)]

def search(y: int, x: int, chain: str):
    global maps, total_visited, ys, xs, h, w

    # 再帰完了条件
    chain_length = len(chain)
    if chain_length >= 2:
        if ((chain[-2:] == 'sn') or
                (chain[-2:] == 'nu') or
                (chain[-2:] == 'uk') or
                (chain[-2:] == 'ke') or
                (chain[-2:] == 'es')):
            if y == h - 1 and x == w - 1:
                print('Yes')
                exit()
            # pass
        else:
            return

    if y == h - 1 and x == w - 1:
        return

    if total_visited[y][x]:
        return
    total_visited[y][x] = True

    # 探索
    for i in range(4):
        y_neighbor = y + ys[i]
        x_neighbor = x + xs[i]

        # 範囲外
        if y_neighbor < 0 or x_neighbor < 0 or y_neighbor >= h or x_neighbor >= w:
            continue

        search(y_neighbor, x_neighbor, chain + maps[y_neighbor][x_neighbor])

search(0, 0, 's')
print('No')