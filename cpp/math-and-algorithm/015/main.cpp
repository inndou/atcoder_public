#include <iostream>

int calcGDC(int x, int y) // 33 88 , 88 33, 33 22, 22 11
{
    if (y == 0)
    {
        return x;
    }

    return calcGDC(y, x % y); // 88 33, 33 22, 22 11, 11 0
}


int main() {
	// int n;
	// std::cin >> n;
	int a, b;
	std::cin >> a >> b;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

    std::cout << calcGDC(a, b) << std::endl;
}

