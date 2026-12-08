# Server Python (Flask) untuk ekstraksi fitur gambar
from flask import Flask, request, jsonify
import cv2
import numpy as np
# Membuat aplikasi Flask
app = Flask(__name__)
# Fungsi untuk mengubah gambar menjadi 512 fitur
def ekstrak_fitur(data_gambar):
    # 1. Mengubah data bytes menjadi gambar OpenCV
    array = np.frombuffer(data_gambar, dtype=np.uint8)
    gambar = cv2.imdecode(array, cv2.IMREAD_COLOR)
    if gambar is None:
        return None
    # 2. Mengubah ukuran gambar
    gambar = cv2.resize(gambar, (256, 256))
    # 3. Mengubah BGR menjadi HSV
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)
    # 4. Menghitung histogram 8 x 8 x 8 = 512 bin
    hist = cv2.calcHist(
        [hsv],
        [0, 1, 2],
        None,
        [8, 8, 8],
        [0, 180, 0, 256, 0, 256]
    )
    # 5. Meratakan dan menormalisasi histogram
    fitur = hist.flatten()
    fitur = fitur / fitur.sum()
    # 6. Membulatkan angka menjadi 6 desimal
    return [round(float(nilai), 6) for nilai in fitur]
# Endpoint GET untuk memeriksa server
@app.route("/", methods=["GET"])
def beranda():

    return jsonify({
        "success": True,
        "message": "Server CBIR Python berjalan"
    })
# Endpoint POST untuk menerima dan memproses gambar
@app.route("/extract", methods=["POST"])
def extract():
    # Memastikan file dikirim dengan nama image
    if "image" not in request.files:
        return jsonify({
            "success": False,
            "message": "File dengan nama 'image' tidak ditemukan"
        }), 400
    # Mengambil file yang dikirim
    file = request.files["image"]
    # Mengekstrak fitur gambar
    fitur = ekstrak_fitur(file.read())
    # Memeriksa apakah file merupakan gambar valid
    if fitur is None:
        return jsonify({
            "success": False,
            "message": "File bukan gambar yang valid"
        }), 400
    # Mengirim hasil ekstraksi dalam format JSON
    return jsonify({
        "success": True,
        "dimensions": len(fitur),
        "features": fitur
    })
# Server Python (Flask) untuk ekstraksi fitur gambar
from flask import Flask, request, jsonify
import cv2
import numpy as np
# Membuat aplikasi Flask
app = Flask(__name__)
# Fungsi untuk mengubah gambar menjadi 512 fitur
def ekstrak_fitur(data_gambar):
    # 1. Mengubah data bytes menjadi gambar OpenCV
    array = np.frombuffer(data_gambar, dtype=np.uint8)
    gambar = cv2.imdecode(array, cv2.IMREAD_COLOR)
    if gambar is None:
        return None
    # 2. Mengubah ukuran gambar
    gambar = cv2.resize(gambar, (256, 256))
    # 3. Mengubah BGR menjadi HSV
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)
    # 4. Menghitung histogram 8 x 8 x 8 = 512 bin
    hist = cv2.calcHist(
        [hsv],
        [0, 1, 2],
        None,
        [8, 8, 8],
        [0, 180, 0, 256, 0, 256]
    )
    # 5. Meratakan dan menormalisasi histogram
    fitur = hist.flatten()
    fitur = fitur / fitur.sum()
    # 6. Membulatkan angka menjadi 6 desimal
    return [round(float(nilai), 6) for nilai in fitur]
# Endpoint GET untuk memeriksa server
@app.route("/", methods=["GET"])
def beranda():
    return jsonify({
        "success": True,
        "message": "Server CBIR Python berjalan"
    })
# Endpoint POST untuk menerima dan memproses gambar
@app.route("/extract", methods=["POST"])
def extract():
    # Memastikan file dikirim dengan nama image
    if "image" not in request.files:
        return jsonify({
            "success": False,
            "message": "File dengan nama 'image' tidak ditemukan"
        }), 400
    # Mengambil file yang dikirim
    file = request.files["image"]
    # Mengekstrak fitur gambar
    fitur = ekstrak_fitur(file.read())
    # Memeriksa apakah file merupakan gambar valid
    if fitur is None:
        return jsonify({
            "success": False,
            "message": "File bukan gambar yang valid"
        }), 400
    # Mengirim hasil ekstraksi dalam format JSON
    return jsonify({
        "success": True,
        "dimensions": len(fitur),
        "features": fitur
    })
# Menjalankan server Flask
if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5001, debug=True)