from flask import Flask, request, render_template
import os

app = Flask(__name__)

@app.route('/', methods=['GET'])
def home():
    return render_template("index.html")

@app.route('/', methods=['KICK', 'FECK', 'SONG'])
def sound():
    return render_template("index.html", sound=f"{request.method.lower()}.mp3")

@app.route('/flag', methods=['POST'])
def flag():
    if "give" in request.form and request.form['give'] == 'flag':
        return os.environ['FLAG']
    return "Almost There"

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=8080)