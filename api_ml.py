from fastapi import FastAPI
from pydantic import BaseModel
import pandas as pd
import joblib

model = joblib.load("model_jurusan.pkl")

app = FastAPI()

class DataSiswa(BaseModel):
    matematika: int
    bahasa_indonesia: int
    pancasila: int
    ipas: int
    minat: str

def kategori_minat(minat):

    minat = minat.lower()

    if minat in ["menggambar", "desain", "fotografer", "fotografi", "musik"]:
        return "visual"

    elif minat in ["sepakbola", "futsal", "berenang", "olahraga", "bersepeda"]:
        return "fisik"

    elif minat in ["alam", "jalan-jalan", "berkebun", "pertanian", "tanaman"]:
        return "alam"

    elif minat in ["menulis", "membaca", "kesehatan", "caregiver"]:
        return "pelayanan"

    else:
        return "lainnya"

@app.post("/prediksi")
def prediksi(data: DataSiswa):

    minat_kategori = kategori_minat(data.minat)

    input_data = pd.DataFrame([{
        "matematika": data.matematika,
        "bahasa_indonesia": data.bahasa_indonesia,
        "pancasila": data.pancasila,
        "ipas": data.ipas,
        "minat_kategori": minat_kategori
    }])

    hasil = model.predict(input_data)[0]
    probabilitas = model.predict_proba(input_data).max()

    return {
        "prediksi_jurusan": hasil,
        "skor_ml": round(float(probabilitas) * 100, 2)
    }