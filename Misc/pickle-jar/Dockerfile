#sudo docker build -t pwn1 .
#sudo docker run -d -p 2237:2237 --rm -it pwn1


FROM ubuntu:18.04

EXPOSE 2337

RUN export DEBIAN_FRONTEND=noninteractive && \
    apt-get -y update && \
    apt-get -y install gcc socat coreutils python3 dos2unix && \
    useradd -m -s /bin/bash ctf

WORKDIR /app


COPY flag.txt /

COPY main.py .
RUN chmod +x main.py && \
    dos2unix main.py && \
    chmod 444 /flag.txt

USER ctf

CMD socat -T 30 \
    TCP-LISTEN:2337,nodelay,reuseaddr,fork \
    EXEC:"stdbuf -i0 -o0 -e0 /app/main.py"