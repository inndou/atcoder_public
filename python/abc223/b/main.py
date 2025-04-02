
s = input()

maps = []
for i in range(len(s)):
    maps.append(s[i:] + s[:i])

print(min(maps))
print(max(maps))
