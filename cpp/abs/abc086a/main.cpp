#include <iostream>

int main() {
    int a, b;
    std::cin >> a >> b;

    std::string ans;
    if((a * b) % 2 == 0) {
        ans = "Even";
    } else {
        ans = "Odd";
    }

    std::cout << ans << std::endl;
}

