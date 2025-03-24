# solution

```python
import requests
import pytesseract
from PIL import Image
from io import BytesIO

s = requests.Session()
s.get("http://127.0.0.1:5003/")
s.get("http://127.0.0.1:5003/?captcha=1")

while True:
    r = s.get("http://127.0.0.1:5003/?captcha=1")
    img = Image.open(BytesIO(r.content))
    img = img.convert('L')
    img = img.point(lambda p: p > 200 and 255)
    extracted_text = pytesseract.image_to_string(img, config='--psm 6').replace(" ", "")
    data = {
        "captcha": extracted_text.strip().upper()
    }
    r = s.post("http://127.0.0.1:5003/", data=data)
    try:
        print(r.text.split("Captchas Solved: ")[1].split("</p>")[0])
    except:
        print(r.text)
        break

```