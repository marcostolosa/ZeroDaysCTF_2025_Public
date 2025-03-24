FROM debian:bullseye-slim

EXPOSE 2337

RUN export DEBIAN_FRONTEND=noninteractive && \
    apt-get -y update && \
    apt-get -y install gcc socat coreutils python3 python3-pip && \
    useradd -m -s /bin/bash ctf

WORKDIR /app


COPY flag.txt /

COPY . .
RUN pip3 install -r requirements.txt
RUN chmod +x chall.py && \
    chmod 444 /flag.txt

USER ctf

CMD socat -T 30 \
    TCP-LISTEN:2337,nodelay,reuseaddr,fork \
    EXEC:"stdbuf -i0 -o0 -e0 /app/chall.py"