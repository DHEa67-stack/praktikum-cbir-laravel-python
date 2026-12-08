import cv2
import numpy as np

gambar = cv2.imread("sample1.jpg")

if gambar is None:
    print("Gambar tidak ditemukan! Pastikan file sample1.jpg ada di folder ini.")
    exit()

print("Ukuran asli gambar  :", gambar.shape)

gambar = cv2.resize(gambar, (256, 256))
print("Ukuran setelah resize:", gambar.shape)

hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)

hist = cv2.calcHist(
    [hsv],
    [0, 1, 2],
    None,
    [8, 8, 8],
    [0, 180, 0, 256, 0, 256]
)

fitur = hist.flatten()
fitur = fitur / fitur.sum()

print("Jumlah fitur        :", len(fitur))
print("Total nilai fitur   :", round(float(fitur.sum()), 4))
print("10 fitur pertama    :", np.round(fitur[:10], 4))

lima_terbesar = np.argsort(fitur)[::-1][:5]

print("5 bin warna paling dominan:")

for nomor_bin in lima_terbesar:
    print(f"  bin ke-{nomor_bin}: {fitur[nomor_bin] * 100:.2f}% piksel")
