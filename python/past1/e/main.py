
n, q = list(map(int, input().split()))

maps = [[False for _ in range(n)] for _ in range(n)]

for _ in range(q):
    queries = input().split()

    if queries[0] == '1':
        # aがbをフォロー
        a = int(queries[1])
        b = int(queries[2])
        maps[a - 1][b - 1] = True
    elif queries[0] == '2':
        # フォロー全返し
        a = int(queries[1])
        followers = []
        for i, i_vals in enumerate(maps):
            for j, j_val in enumerate(i_vals):
                if maps[j][a - 1]:
                    maps[a - 1][j] = True
    else:
        # フォローのフォロー
        a = int(queries[1])
        map_value_news = maps[a - 1].copy()
        for i, i_val in enumerate(maps[a - 1]):
            if i_val:
                for j, j_val in enumerate(maps[i]):
                    if j_val:
                        map_value_news[j] = True

        maps[a - 1] = map_value_news

for map_values in maps:
    for i in map_values:
        if i:
            print('Y', end='')
        else:
            print('N', end='')
    print()





