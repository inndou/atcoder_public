#include <iostream>

int main()
{
    long n;
    std::cin >> n;

    long n3 = n / 3;
    long n5 = n / 5;
    long n35 = n / 15;

    std::cout << n3 + n5 - n35 << std::endl;
}
