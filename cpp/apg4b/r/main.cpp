#include <iostream>
#include <vector>

int main(){
    std::vector<int> vector(5);
    for(int i = 0; i < 5; i++) {
        std::cin >> vector.at(i);
    }

    int i_prev = - 1;
    for(int i: vector) {
        if(i_prev == i) {
            std::cout << "YES" << std::endl;
            return 0;
        }
        i_prev = i;
    }

    std::cout << "NO" << std::endl;
}
