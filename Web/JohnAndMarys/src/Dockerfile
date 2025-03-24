FROM python:3.10-alpine

WORKDIR /app

COPY . /app
RUN pip3 install -r requirements.txt
ENV FLASK_APP="/app"
EXPOSE 5000
ENTRYPOINT ["flask"]
CMD ["--app", "app", "run", "-h", "0.0.0.0"]