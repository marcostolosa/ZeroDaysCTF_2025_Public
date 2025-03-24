FROM node:current-alpine
RUN apk add python3 make g++ sudo bash nano vim util-linux screen openssh openrc 
RUN ssh-keygen -A \
    && mkdir -p /run/openrc \
    && touch /run/openrc/softlevel

COPY app /app
WORKDIR /app
RUN npm install

RUN adduser -D layperson; echo 'layperson:verysecurepasswordyes' | chpasswd

RUN adduser -D curate; echo 'curate:dougal123' | chpasswd
COPY flag1.txt /home/curate/flag1.txt
RUN echo 'dougal123' > /home/curate/password.txt \
    && chown curate:curate /home/curate/*.txt \
    && chmod 777 /home/curate/password.txt \
    && chmod 400 /home/curate/flag1.txt \
    && rm /bin/su \
    && apk add util-linux-login

RUN adduser -D priest
RUN echo 'curate ALL = (priest) NOPASSWD: ALL' >> /etc/sudoers
COPY flag2.txt /home/priest/flag2.txt
RUN chown priest:priest /home/priest/flag2.txt && \
    chmod 400 /home/priest/flag2.txt

RUN adduser -D bishop; echo 'bishop:thisneedsapasswordforkeyauthtoworkIDKdontask' | chpasswd
COPY flag3.txt /home/bishop/flag3.txt
RUN mkdir /home/bishop/.ssh \
    && chown -R bishop:bishop /home/bishop/flag3.txt \
    && chmod 400 /home/bishop/flag3.txt \
    && chmod 777 /home/bishop/.ssh/ \
    && echo 'StrictModes no' >> /etc/ssh/sshd_config 

EXPOSE 80
ENTRYPOINT ["sh", "-c", "rc-status;rc-service sshd start;node /app/server.mjs"]
