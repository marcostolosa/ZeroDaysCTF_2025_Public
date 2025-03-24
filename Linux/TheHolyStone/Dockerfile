FROM node:current-bookworm
RUN apt update && apt install -y python3 make g++ sudo bash nano vim bible-kjv less cron php

COPY app /app
WORKDIR /app
RUN npm install

RUN adduser bishop; echo 'bishop:verysecurepasswordyes' | chpasswd
COPY flag.txt /flag.txt
COPY crontab /var/spool/cron/crontabs/root
COPY script.php /root/script.php
RUN chmod u+s /usr/bin/bible \
    && chown root:root /flag.txt \
    && chmod 400 /flag.txt \
    && chown root:crontab /var/spool/cron/crontabs/root \
    && chmod 644 /var/spool/cron/crontabs/root \
    && chmod o+x /var/spool/cron/crontabs/

EXPOSE 80
# service cron start
ENTRYPOINT ["sh", "-c", "service cron start;node /app/server.mjs"]