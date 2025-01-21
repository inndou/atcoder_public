
ax, ay = map(int, input().split())
bx, by = map(int, input().split())
cx, cy = map(int, input().split())
dx, dy = map(int, input().split())

def crossProduct(x1, y1, x2, y2):
    return x1 * y2 - x2 * y1

is_success = True
if crossProduct(bx - ax, by - ay, cx - bx, cy - by) <= 0:
    is_success = False
if crossProduct(cx - bx, cy - by, dx - cx, dy - cy) <= 0:
    is_success = False
if crossProduct(dx - cx, dy - cy, ax - dx, ay - dy) <= 0:
    is_success = False
if crossProduct(ax - dx, ay - dy, bx - ax, by - ay) <= 0:
    is_success = False


if is_success:
    print('Yes')
else:
    print('No')




