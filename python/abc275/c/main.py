
#n, m = map(int, input().split())
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())


s_s = []
for i in range(9):
    s_s = s_s + list(input().strip())

ans = 0
for i in range(81):
    for j in range(i + 1, 81):
        for k in range(j + 1, 81):
            for l in range(k + 1, 81):

                x_i = i // 9
                y_i = i % 9
                x_j = j // 9
                y_j = j % 9
                x_k = k // 9
                y_k = k % 9
                x_l = l // 9
                y_l = l % 9
                if(s_s[i] == '.' or s_s[j] == '.' or s_s[k] == '.' or s_s[l] == '.'):
                    continue

                if((x_j - x_i) + (x_k - x_i) == (x_l - x_i)
                    and (y_j - y_i) + (y_k - y_i) == (y_l - y_i)
                    ):
                    ans += 1
                elif((x_i - x_j) + (x_k - x_j) == (x_l - x_j)
                    and (y_i - y_j) + (y_k - y_j) == (y_l - y_j)
                    ):
                    ans += 1
                elif((x_i - x_k) + (x_j - x_k) == (x_l - x_k)
                    and (y_i - y_k) + (y_j - y_k) == (y_l - y_k)
                    ):
                    ans += 1

print(ans)




