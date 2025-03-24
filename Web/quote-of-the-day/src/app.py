from flask import Flask, request, render_template, jsonify
import random
import requests

app = Flask(__name__)

USERS = {}
QUOTES = [
    "Pat was wondering if he could put his massive tool in my box.",
    "I hear you're a racist now father.",
    "As long as I can have a go at the Greeks.",
    "That would be an ecumenical matter.",
    "Is there anything to be said for another mass?",
    "I've had my fun and that's all that matters.",
    "I'm putting you on my list of enemies.",
    "DRINK!",
    "Look, here's me eating Tony. NOM NOM NOM!",
    "That money was just resting in my account.",
    "Down with this sort of thing!",
    "Careful now!",
    "These are small... but the ones out there are far away.",
    "It's Ireland's biggest lingerie section, I understand.",
    "God, Ted, do you remember that fella who was so good at fashion, they had to shoot him?",
    "FECK!",
    "ARSE!",
    "GIRLS!",
    "Ah, go on, go on, go on, go on, go on, go on, go on, go on, go on, go on...",
    "You will have a cup of tea",
    "Maybe I like the misery!"
]

@app.route('/')
def index():
    return render_template('index.html')

@app.route('/test')
def test():
    test_quote = request.args.get('quote')
    return render_template('test.html', test_quote=test_quote)

@app.route('/api/quote', methods=['GET'])
def token():
    auth_header = request.headers.get('Authorization')
    debug_quote = request.headers.get("X-Debug-Quote")
    if debug_quote:
        return jsonify({"quote": debug_quote})
    elif not auth_header:
        return jsonify({"Authorization": auth_header, "error": "Authorization does not exist"}), 401
    
    elif auth_header in USERS:
        quote = USERS[auth_header]
    else:
        quote = random.choice(QUOTES)
        USERS[auth_header] = quote
    return jsonify({"quote": quote})

@app.route('/api/report', methods=['POST'])
def report():
    url = request.json.get('url')
    r = requests.post('http://bot:3000/visit', json={"url": url})
    if r.status_code == 200:
        return jsonify({"status": "success"})
    return jsonify({"status": "failure"})


if __name__ == "__main__":
    app.run(host='0.0.0.0', port=5000)
