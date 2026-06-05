import pandas as pd
import joblib

from sklearn.model_selection import train_test_split
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder
from sklearn.pipeline import Pipeline
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report

data = pd.read_csv("data_siswa.csv")

def kategori_minat(minat):
    minat = str(minat).lower()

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

data["minat_kategori"] = data["minat"].apply(kategori_minat)

X = data[[
    "matematika",
    "bahasa_indonesia",
    "pancasila",
    "ipas",
    "minat_kategori"
]]

y = data["jurusan"]

print("Jumlah data per jurusan:")
print(y.value_counts())
print()

preprocess = ColumnTransformer(
    transformers=[
        ("minat_encoder", OneHotEncoder(handle_unknown="ignore"), ["minat_kategori"])
    ],
    remainder="passthrough"
)

model = Pipeline(steps=[
    ("preprocess", preprocess),
    ("classifier", RandomForestClassifier(
        n_estimators=200,
        random_state=42,
        class_weight="balanced"
    ))
])

X_train, X_test, y_train, y_test = train_test_split(
    X, y,
    test_size=0.25,
    random_state=42,
    stratify=y
)

model.fit(X_train, y_train)

y_pred = model.predict(X_test)

akurasi = accuracy_score(y_test, y_pred)

print("Akurasi Model:", round(akurasi * 100, 2), "%")
print("\nClassification Report:")
print(classification_report(y_test, y_pred, zero_division=0))

joblib.dump(model, "model_jurusan.pkl")

print("\nModel berhasil disimpan sebagai model_jurusan.pkl")