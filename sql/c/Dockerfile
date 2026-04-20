FROM mysql:8.0

RUN microdnf install -y cmake gcc make libcurl-devel && \
    microdnf clean all

WORKDIR /src
COPY CMakeLists.txt point.h point.c udf.c main.c ./
COPY include/ ./include/

RUN cmake . -B /build -DCMAKE_BUILD_TYPE=Release && \
    cmake --build /build --target addr_to_point

RUN mkdir -p /mysql-plugins

CMD ["cp", "/build/addr_to_point.so", "/mysql-plugins/addr_to_point.so"]
