
h1, w1 = map(int, input().split())
a_s = {}
for i in range(h1):
   a_s[i] = (map(int, input().split(' ')))

h2, w2 = map(int, input().split())
b_s = {}
for i in range(h2):
    b_s[i] = (map(int, input().split(' ')))



def dfs(maps: dict, height, width):
    # 再帰完了条件
    if height == h2 and width == w2:
        pass

    # TODO 実際には抜かない処理
    if height > h2:
        for key, values in maps.items():
            del maps[key]
            dfs(maps)
            maps[key] = values
    elif width > w2:
        for i in range(width):
            for i in range(height):
                pass







