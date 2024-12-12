#include <iostream>

int main() {
    int n, q;
    std::cin >> n >> q;

    long dists[100000];
    dists[0] = 0;
    for(int i = 1; i <= n; i++)
    {
        int a;
        std::cin >> a;
        dists[i] = dists[i - 1] + a;
    }

    for(int i = 1; i <= q; i++)
    {
        int l, r;
        std::cin >> l >> r;
        std::cout << (dists[r] - dists[l - 1]) << std::endl;
    }
}




