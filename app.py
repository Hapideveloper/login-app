from flask import Flask, request, jsonify
from flask_cors import CORS
import jwt, datetime
from functools import wraps

app = Flask(__name__)
CORS(app)  # <-- this allows your frontend to call Flask
app.config['SECRET_KEY'] = "mysecretkey"

SECRET_KEY = "mysecretkey"

# users database
users = {
    "admin": {"password": "admin123", "role": "admin"},
    "user": {"password": "user123", "role": "user"}
}

# role permissions
permissions = {
    "admin": ["read", "delete"],
    "user": ["read"]
}


def token_required(f):
    @wraps(f)
    def decorated(*args, **kwargs):
        token = request.headers.get("Authorization")

        if not token:
            return jsonify({"message": "Token missing"}), 401

        try:
            data = jwt.decode(token, SECRET_KEY, algorithms=["HS256"])
            request.user = data
        except jwt.ExpiredSignatureError:
            return jsonify({"message": "Token expired"}), 401
        except:
            return jsonify({"message": "Invalid token"}), 401

        return f(*args, **kwargs)

    return decorated


def permission_required(action):
    def decorator(f):
        @wraps(f)
        def decorated(*args, **kwargs):

            role = request.user["role"]

            if action not in permissions[role]:
                return jsonify({"message": "Access denied"}), 403

            return f(*args, **kwargs)

        return decorated
    return decorator


@app.route("/login", methods=["POST"])
def login():

    data = request.json
    username = data.get("username")
    password = data.get("password")

    user = users.get(username)

    if not user or user["password"] != password:
        return jsonify({"message": "Invalid credentials"}), 401

    token = jwt.encode(
        {
            "username": username,
            "role": user["role"],
            "exp": datetime.datetime.utcnow() + datetime.timedelta(minutes=5)
        },
        SECRET_KEY,
        algorithm="HS256"
    )

    return jsonify({"token": token})


@app.route("/resource", methods=["GET"])
@token_required
@permission_required("read")
def resource():
    return jsonify({"message": "Resource accessed"})


@app.route("/delete", methods=["DELETE"])
@token_required
@permission_required("delete")
def delete():
    return jsonify({"message": "Resource deleted"})


app.run(debug=True)
if __name__ == "__main__":
    app.run(debug=True, host="0.0.0.0", port=5000)