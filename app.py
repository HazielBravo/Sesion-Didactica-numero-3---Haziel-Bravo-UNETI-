Python 3.13.5 (tags/v3.13.5:6cb20a2, Jun 11 2025, 16:15:46) [MSC v.1943 64 bit (AMD64)] on win32
Enter "help" below or click "Help" above for more information.
from flask import Flask, render_template, request, redirect, url_for, session, flash
import mysql.connector
from mysql.connector import Error
import os
from werkzeug.utils import secure_filename
import bcrypt
from datetime import datetime

app = Flask(__name__)
app.secret_key = 'tu_clave_secreta_aqui'  # Cambia por una clave segura

# Configuración de la base de datos
db_config = {
    'host': os.getenv('DATABASE_HOST', 'db'),
    'user': os.getenv('DATABASE_USER', 'root'),
    'password': os.getenv('DATABASE_PASSWORD', 'rootpassword'),
    'database': os.getenv('DATABASE_NAME', 'ven_economia')
}

# Función para conectar a la base de datos
def get_db_connection():
    try:
        connection = mysql.connector.connect(**db_config)
...         return connection
...     except Error as e:
...         print(f"Error connecting to MySQL: {e}")
...         return None
... 
... # Ruta principal
... @app.route('/')
... def index():
...     conn = get_db_connection()
...     indicadores = []
...     noticias = []
...     if conn:
...         cursor = conn.cursor(dictionary=True)
...         # Cargar indicadores
...         cursor.execute("""
...             SELECT i.*, u.username AS autor
...             FROM indicadores i
...             LEFT JOIN usuarios u ON i.user_id = u.id
...             ORDER BY i.fecha ASC
...         """)
...         indicadores = cursor.fetchall()
...         # Cargar noticias
...         cursor.execute("""
...             SELECT n.*, u.username AS autor
...             FROM noticias n
...             LEFT JOIN usuarios u ON n.user_id = u.id
...             ORDER BY n.fecha DESC
...         """)
...         noticias = cursor.fetchall()
...         cursor.close()
...         conn.close()
...     return render_template('index.html', indicadores=indicadores, noticias=noticias)
... 
... # Otras rutas: login, registrar, agregar_indicador, agregar_noticia, editar_indicador, editar_noticia, eliminar_indicador, eliminar_noticia, logout
... # Implementa cada una basándote en tu código PHP.
... 
... if __name__ == '__main__':
