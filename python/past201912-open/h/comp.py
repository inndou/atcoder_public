N = int(input())
C = list(map(int, input().split()))
Q = int(input())
# 合計販売枚数を記録する変数
single_sell = 0
# 全種類販売で販売した 1 種類あたりの枚数
odd_even_sell = 0
# セット販売で販売した 1 種類あたりの枚数
odd_sell = 0
# セット販売対象の C の最小値を記録する変数
odd_min = 1000000000
# セット販売対象でない C の最小値を記録する変数
even_min = 1000000000
for i in range(0, N):
    if i % 2 == 0:
        odd_min = min(C[i], odd_min)
    else:
        even_min = min(C[i], even_min)

for _ in range(0, Q):
    query = list(map(int, input().split()))
    if query[0] == 1:
        # 単品販売の場合

        x = query[1] - 1
        a = query[2]
        # カード x の残っている枚数を計算する
        if x % 2 == 0:
            # セット販売対象のカードの場合
            card_x = C[x] - odd_even_sell - odd_sell
        else:
            # セット販売対象のカードではない場合
            card_x = C[x] - odd_even_sell
        # カード x が a 枚以上残っていれば a 枚売る
        if card_x >= a:
            C[x] -= a
            single_sell += a
            if x % 2 == 0:
                odd_min = min(C[x], odd_min)
            else:
                even_min = min(C[x], even_min)
    elif query[0] == 2:
        # セット販売の場合
        a = query[1]
        # i%2==0 となる C[i] の最小値について、そのカードが a 枚以上あるかどうか調べる
        # a 枚以上の場合、 a 枚ずつ売る
        if odd_min - odd_sell - odd_even_sell >= a:
            odd_sell += a
    elif query[0] == 3:
        # 全種類販売の場合
        a = query[1]
        # C の最小値について、そのカードが a 枚以上あるかどうか調べる
        # a 枚以上の場合、 a 枚ずつ売る
        if min(odd_min - odd_sell - odd_even_sell, even_min - odd_even_sell) >= a:
            odd_even_sell += a
# セット販売した枚数を合算する
for i in range(0, N):
    if i % 2 == 0:
        single_sell += odd_sell

# 全種類販売した枚数を合算する
single_sell += odd_even_sell * N
print(single_sell)




















# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
