
s = input().strip()
t = input().strip()
#n, m = map(int, input().split())
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())

first_match_count: int = 0
last_match_count: int = 0
for i in range(len(t)):
    if s[i] == t[i] or s[i] == '?' or t[i] == '?':
        first_match_count += 1
    else:
        break

for i in range(len(t) - 1, -1, -1):
    # print(i)
    # print(s[len(s) - len(t) + i], t[i])
    if s[len(s) - len(t) + i] == t[i] or s[len(s) - len(t) + i] == '?' or t[i] == '?':
        last_match_count += 1
    else:
        break

# print(first_match_count, last_match_count)

for i in range(len(t) + 1):
    first = i
    last = len(t) - i
    # print(first)
    # print(last)
    if first_match_count >= first and last_match_count >= last:
        print('Yes')
    else:
        print('No')

# print(first_match_count, last_match_count)


