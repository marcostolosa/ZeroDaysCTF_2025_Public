import secrets
import uuid
import time
from flask import session, Flask, render_template, request, redirect

app = Flask(__name__)
app.secret_key = secrets.token_hex(48)
flag = open('flag.txt').read()
session_data = {}

@app.before_request
def init_session():
    if 'session_id' not in session:
        sess_id = str(uuid.uuid4())
        session['session_id'] = sess_id
        session_data[sess_id] = {'whiskey_limit': 2, 'orders':[]}
    
@app.route('/')
def index():
    return render_template('index.html')

@app.route('/order', methods=['GET','POST'])
def order():
    if request.method != 'POST':
        return redirect("/")
    sess_id = session.get('session_id')
    whiskey_limit = session_data[sess_id].get('whiskey_limit')
    time.sleep(1) 
    order = request.json
    order['quantity'] = int(order['quantity'])
    if order['quantity']<1:
        return "Order fail - quantity must be greater than zero"
    if order['item'] not in ["whiskey", "candles", "tea"]:
        return "Order fail - invalid item, we dont stock that!"
    if order['item'] == 'whiskey':
        if order['quantity'] <= whiskey_limit:
            session_data[sess_id]['whiskey_limit'] = whiskey_limit - order['quantity']
        else:
            return "Order fail - over whiskey limit"
    session_data[sess_id]['orders'].append((order['item'], order['quantity']))
    return f"Order placed successfully: {order['item']} x {order['quantity']}"

@app.route('/order-list')
def orderlist():
    flagval = "No flag yet, not enough drink ordered"
    sess_id = session.get('session_id')
    orders = session_data[sess_id]['orders']
    drink_count = 0
    for order in orders:
        item,quantity = order
        if item == 'whiskey':
            drink_count+=quantity
    if drink_count > 2:
        flagval = flag
    return render_template('orderlist.html', orders=orders, whiskey_limit=session_data[sess_id]['whiskey_limit'], flag=flagval)

@app.route('/new-session')
def newsession():
    sess_id = session.get('session_id')
    del session_data[sess_id]
    del session['session_id']
    init_session()
    return redirect("/")

if __name__ == '__main__':
    app.run()