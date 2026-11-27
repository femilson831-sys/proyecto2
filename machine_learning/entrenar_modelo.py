
from pathlib import Path

import joblib
import numpy as np
import pandas as pd

from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error


# ========================================
# CONFIGURACIÓN
# ========================================

BASE_DIR = Path(__file__).resolve().parent

CARPETA_MODELOS = BASE_DIR / "modelos"
CARPETA_MODELOS.mkdir(exist_ok=True)

RUTA_MODELO = (
    CARPETA_MODELOS / "modelo_ventas_demo.pkl"
)

rng = np.random.default_rng(42)


# ========================================
# GENERAR DATOS DE PRUEBA
# ========================================

def generar_datos():

    fechas = pd.date_range(
        start="2025-01-01",
        periods=365,
        freq="D"
    )

    registros = []

    for fecha in fechas:

        demanda = 12

        if fecha.day_of_week in [5, 6]:
            demanda += 8

        cantidad = max(
            0,
            round(demanda + rng.normal(0, 3))
        )

        registros.append({
            "fecha": fecha,
            "cantidad_vendida": cantidad
        })

    return pd.DataFrame(registros)


# ========================================
# ENTRENAR RANDOM FOREST
# ========================================

def entrenar():

    print("================================")
    print(" MACHINE LEARNING - NANOS")
    print("================================")

    datos = generar_datos()

    datos["dia_semana"] = datos["fecha"].dt.day_of_week
    datos["mes"] = datos["fecha"].dt.month
    datos["dia_mes"] = datos["fecha"].dt.day

    datos["ventas_ayer"] = (
        datos["cantidad_vendida"].shift(1)
    )

    datos["ventas_hace_7_dias"] = (
        datos["cantidad_vendida"].shift(7)
    )

    datos["promedio_7_dias"] = (
        datos["cantidad_vendida"]
        .shift(1)
        .rolling(7)
        .mean()
    )

    datos = datos.dropna()

    columnas = [
        "dia_semana",
        "mes",
        "dia_mes",
        "ventas_ayer",
        "ventas_hace_7_dias",
        "promedio_7_dias"
    ]

    # Entrenamiento con fechas anteriores.
    # Evaluación con fechas posteriores.
    limite = int(len(datos) * 0.8)

    entrenamiento = datos.iloc[:limite]
    prueba = datos.iloc[limite:]

    X_train = entrenamiento[columnas]
    y_train = entrenamiento["cantidad_vendida"]

    X_test = prueba[columnas]
    y_test = prueba["cantidad_vendida"]

    modelo = RandomForestRegressor(
        n_estimators=150,
        max_depth=8,
        random_state=42
    )

    modelo.fit(X_train, y_train)

    predicciones = modelo.predict(X_test)

    error = mean_absolute_error(
        y_test,
        predicciones
    )

    print(f"Registros: {len(datos)}")
    print(f"Error promedio MAE: {error:.2f}")

    joblib.dump({
        "modelo": modelo,
        "columnas": columnas,
        "tipo_datos": "simulados"
    }, RUTA_MODELO)

    print("Modelo entrenado correctamente")
    print(f"Guardado en: {RUTA_MODELO}")


if __name__ == "__main__":
    entrenar()
