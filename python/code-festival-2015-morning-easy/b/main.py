
n = input()
s = input()

ans = 0
if len(s) % 2 == 1:
    print("-1")
    exit()
else:
    s_pres = s[:int(len(s) / 2)]
    s_posts = s[int(len(s) / 2):]
    for i in range(0, int(len(s) / 2)):
        if(s_pres[i] != s_posts[i]):
            ans += 1


print(ans)
