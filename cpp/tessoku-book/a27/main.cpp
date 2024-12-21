#include <iostream>

int gcd(int x, int y)
{
    if(y == 0) {
        return x;
    } else {
        return gcd(y, x % y);
    }
}

int main()
{
    int a, b;
    std::cin >> a >> b;

    int ans = gcd(a, b) ;
    std::cout << ans << std::endl;
}




