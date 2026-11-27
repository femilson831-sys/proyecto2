import os
from datetime import date, datetime, timedelta
from typing import Optional

import numpy as np
import pandas as pd
import psycopg2

from dotenv import load_dotenv
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error

load_dotenv()

app = FastAPI(
    title="Minisúper Nanos - Machine Learning",
    version="2.0"
)


class SolicitudPrediccion(BaseModel):
    producto_id: int = Field(gt=0)
    dias: int = Field(default=7, ge=1, le=30)


def conexion_bd():
    return psycopg2.connect(
        host=os.getenv("PGHOST", "127.0.0.1"),
        port=int(os.getenv("PGPORT", "5432")),
        dbname=os.getenv("PGDATABASE", ""),
        user=os.getenv("PGUSER", "postgres"),
        password=os.getenv("PGPASSWORD", "")
    )


def obtener_historial(producto_id):
    conexion = None

    try:
        conexion = conexion_bd()

        with conexion.cursor() as cursor:
            cursor.execute(
                """
                SELECT id, nombre
                FROM productos
                WHERE id = %s
                """,
                (producto_id,)
            )

            producto = cursor.fetchone()

            if not producto:
                raise HTTPException(
                    status_code=404,
                    detail="Producto no encontrado"
                )

            cursor.execute(
                """
                SELECT fecha, cantidad
                FROM ml_ventas_simuladas
                WHERE producto_id = %s
                  AND origen = 'simulacion'
                ORDER BY fecha ASC
                """,
                (producto_id,)
            )

            registros = cursor.fetchall()

        return {
            "id": producto[0],
            "nombre": producto[1],
            "registros": registros
        }

    except psycopg2.Error as error:
        raise HTTPException(
            status_code=500,
            detail="Error al consultar PostgreSQL"
        ) from error

    finally:
        if conexion is not None:
            conexion.close()


def crear_variables(fechas, fecha_inicial):
    fechas = pd.DatetimeIndex(
        pd.to_datetime(fechas)
    )

    dias_mes = fechas.day
    dia_semana = fechas.dayofweek

    return pd.DataFrame({
        "dia_semana": dia_semana,
        "dia_mes": dias_mes,
        "mes": fechas.month,
        "fin_semana": (dia_semana >= 5).astype(int),
        "quincena": (
            (dias_mes <= 2) |
            ((dias_mes >= 15) & (dias_mes <= 16))
        ).astype(int),
        "tendencia": (
            fechas - pd.Timestamp(fecha_inicial)
        ).days.astype(int),
        "dia_anio": fechas.dayofyear
    })


def preparar_datos(registros):
    df = pd.DataFrame(
        registros,
        columns=["fecha", "cantidad"]
    )

    df["fecha"] = pd.to_datetime(df["fecha"])
    df["cantidad"] = pd.to_numeric(
        df["cantidad"],
        errors="coerce"
    )

    df = df.dropna()
    df = df.sort_values("fecha")

    if df.empty:
        raise HTTPException(
            status_code=422,
            detail="El producto no tiene historial"
        )

    if df["fecha"].duplicated().any():
        raise HTTPException(
            status_code=422,
            detail="Existen fechas duplicadas en el historial"
        )

    fechas_esperadas = pd.date_range(
        df["fecha"].min(),
        df["fecha"].max(),
        freq="D"
    )

    if len(fechas_esperadas) != len(df):
        raise HTTPException(
            status_code=422,
            detail="El historial tiene días faltantes"
        )

    return df.reset_index(drop=True)


def nuevo_modelo():
    return RandomForestRegressor(
        n_estimators=300,
        max_depth=10,
        min_samples_leaf=3,
        random_state=42,
        n_jobs=-1
    )


def calcular_prediccion(producto_id, dias):
    producto = obtener_historial(producto_id)
    df = preparar_datos(producto["registros"])

    if len(df) < 90:
        raise HTTPException(
            status_code=422,
            detail=(
                "Se necesitan al menos 90 días "
                "de historial para esta demostración"
            )
        )

    fecha_inicial = df["fecha"].iloc[0]
    ultima_fecha = df["fecha"].iloc[-1]

    X = crear_variables(
        df["fecha"],
        fecha_inicial
    )

    y = df["cantidad"].astype(float).to_numpy()

    # Validación temporal:
    # los últimos 30 días se reservan para evaluar.
    corte = len(df) - 30

    X_train = X.iloc[:corte]
    X_test = X.iloc[corte:]

    y_train = y[:corte]
    y_test = y[corte:]

    modelo_validacion = nuevo_modelo()
    modelo_validacion.fit(X_train, y_train)

    pred_test = np.maximum(
        0,
        modelo_validacion.predict(X_test)
    )

    mae = float(
        mean_absolute_error(y_test, pred_test)
    )

    suma_real = float(np.sum(np.abs(y_test)))

    wape = (
        float(
            np.sum(np.abs(y_test - pred_test))
            / suma_real * 100
        )
        if suma_real > 0
        else None
    )

    # Intervalo experimental basado en errores
    # absolutos de validación, no calibrado al 95%.
    errores = np.abs(y_test - pred_test)

    margen = float(
        np.quantile(errores, 0.90)
    )

    # Entrenamiento final con los 180 días
    modelo_final = nuevo_modelo()
    modelo_final.fit(X, y)

    fechas_futuras = pd.date_range(
        ultima_fecha + timedelta(days=1),
        periods=dias,
        freq="D"
    )

    X_futuro = crear_variables(
        fechas_futuras,
        fecha_inicial
    )

    estimaciones = np.maximum(
        0,
        modelo_final.predict(X_futuro)
    )

    predicciones = []

    for fecha, estimacion in zip(
        fechas_futuras,
        estimaciones
    ):
        predicciones.append({
            "fecha": fecha.strftime("%Y-%m-%d"),
            "cantidad_predicha": round(
                float(estimacion), 2
            ),
            "minimo": round(
                max(0, float(estimacion) - margen), 2
            ),
            "maximo": round(
                float(estimacion) + margen, 2
            )
        })

    comparacion = []

    for i in range(len(y_test)):
        comparacion.append({
            "fecha": df["fecha"].iloc[
                corte + i
            ].strftime("%Y-%m-%d"),
            "real": round(float(y_test[i]), 2),
            "predicho": round(
                float(pred_test[i]), 2
            )
        })

    return {
        "estado": "correcto",
        "modo": "simulacion",
        "origen": "ml_ventas_simuladas",
        "producto_id": producto["id"],
        "producto": producto["nombre"],
        "modelo": "Random Forest Regressor",
        "dias": dias,
        "dias_entrenamiento": len(df),
        "total_predicho": round(
            float(np.sum(estimaciones)), 2
        ),
        "promedio_diario": round(
            float(np.mean(estimaciones)), 2
        ),
        "evaluacion": {
            "dias_prueba": len(y_test),
            "mae": round(mae, 3),
            "wape_porcentaje": (
                round(wape, 2)
                if wape is not None
                else None
            )
        },
        "intervalo": {
            "metodo": "Error absoluto de validacion",
            "cuantil": 0.90,
            "margen": round(margen, 2),
            "nota": (
                "Intervalo experimental sin "
                "garantia de cobertura estadistica"
            )
        },
        "predicciones": predicciones,
        "comparacion": comparacion
    }


@app.get("/")
def inicio():
    return {
        "estado": "activo",
        "servicio": "Machine Learning Minisuper Nanos"
    }


@app.post("/predecir")
def predecir(solicitud: SolicitudPrediccion):
    return calcular_prediccion(
        producto_id=solicitud.producto_id,
        dias=solicitud.dias
    )
