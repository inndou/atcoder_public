#include <iostream>
#include <cmath>

using namespace std;

int main() {
    long long n;
    cin >> n;

    for (long long y = 1; pow(y, 3) <= pow(10, 19); y++) {
        long long rest = n + pow(y, 3);

        long long ok = -1;
        long long ng = rest + 1;

        while (ng - ok > 1) {
            long long mid = (ok + ng) / 2;
            if (pow(mid, 3) <= rest) {
                ok = mid;
            } else {
                ng = mid;
            }
        }

        if (n + pow(y, 3) == pow(ok, 3)) {
            cout << ok << " " << y << endl;
            return 0;
        }
    }

    cout << "-1" << endl;
    return 0;
}
