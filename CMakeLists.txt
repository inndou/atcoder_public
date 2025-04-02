cmake_minimum_required(VERSION 3.29)
project(atcoder)

set(CMAKE_CXX_STANDARD 17)
set(CMAKE_CXX_STANDARD_REQUIRED ON)

include_directories(
        /usr/include/c++/11
        /usr/include/c++/11/x86_64-redhat-linux
        /usr/include/c++/11/backward
        /usr/lib/gcc/x86_64-redhat-linux/11/include
        /usr/local/include
        /usr/include
)

add_executable(atcoder
        cpp/tessoku-book/a23/main.cpp
)
