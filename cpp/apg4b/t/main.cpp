#include <iostream>
#include <vector>


int main() {
    int n, m;
    std::cin >> n >> m;

    std::vector<std::vector<char>> maps(n, std::vector<char>(n, '-'));

    for(int i = 0; i < m; i++) {
        int a, b;
        std::cin >> a >> b;

        maps.at(a - 1).at(b - 1) = 'o';
        maps.at(b - 1).at(a - 1) = 'x';
    }

    for(int i = 0; i < n; i++) {
        for(int j = 0; j < n; j++) {
            std::cout << maps.at(i).at(j);
            if(j != n - 1) {
                std::cout << ' ';
            }
        }
        std::cout << std::endl;
    }
}
