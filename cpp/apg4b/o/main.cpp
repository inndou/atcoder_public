#include <bits/stdc++.h>


int main(){
    int a, b, c;
    std::cin >> a >> b >> c;
    int min = std::numeric_limits<int>::max();
    min = std::min(min, a);
    min = std::min(min, b);
    min = std::min(min, c);

    int max = std::numeric_limits<int>::min();
    max = std::max(max, a);
    max = std::max(max, b);
    max = std::max(max, c);

    std::cout << max - min << std::endl;
}

