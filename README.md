# Sistema de Registro Técnico y Censo Deportivo 

[![Estado del Proyecto](https://img.shields.io/badge/Estado-Producción-success.svg)](https://tendopos.cloud/entrenadores/index.php)
[![Plataforma](https://img.shields.io/badge/Plataforma-Bacalar-blue.svg)](#)
[![Tecnología](https://img.shields.io/badge/Tecnologías-PHP%20%7C%20MySQL%20%7C%20JS-critical.svg)](#)

Proyecto oficial desarrollado como parte de la **Estadía Profesional** para la **Dirección de Deportes del Municipio de Bacalar, Quintana Roo**. El sistema tiene la finalidad de modernizar, estructurar y asegurar el registro técnico del capital humano y material deportivo administrado por el municipio.

---

## 🎯 Objetivo General
Crear una plataforma institucional integral que permita gestionar la información relacionada al ecosistema deportivo del municipio, permitiendo llevar un control riguroso del censo de entrenadores, atletas, espacios e infraestructura deportiva, y su documentación legal, abandonando los sistemas obsoletos basados en papel y hojas de cálculo.

## ⚙️ Características y Módulos Principales

### 1. Panel de Administración Central (Dirección de Deportes)
- **Dashboard Estadístico:** Visualización en tiempo real de la cantidad de deportistas inscritos, entrenadores activos, espacios designados y distribución por disciplinas.
- **Gestión de Entrenadores (Alta/Baja/Validación):** Control total del personal. Solo la administración central puede autorizar el registro final de un entrenador una vez validados sus documentos.
- **Auditoría Documental:** Sistema de revisión de los expedientes PDF subidos (INE, CURP, Certificados Médicos) con capacidad para aprobar o rebotar expedientes.
- **Gestión de Sedes y Disciplinas:** Control de los polígonos e instalaciones donde se practica deporte dentro de la geografía del municipio, así como categorización de cada disciplina impartida.

### 2. Panel del Entrenador (Módulo de Operación)
- **Registro y Autenticación:** Cada entrenador tiene una cuenta segura y cifrada.
- **Mi Expediente:** Área donde el entrenador puede conformar su expediente personal digitalizando sus certificaciones, identificaciones y currículum.
- **Censo de Deportistas:** Funcionalidad crítica donde cada entrenador puede dar de alta a los atletas bajo su cargo. 
- **Upload Inteligente de Documentación:** Sistema de carga de expedientes por atleta (Acta de nacimiento, Seguro, Certificado Médico, CURP). El backend organiza paramétricamente cada PDF.

### 3. Modelo de Datos Modular
- El sistema cuenta con migración y mapeamiento estructurado enfocado en escalabilidad relacional. Divide eficientemente las entidades: `usuarios`, `entrenadores`, `deportistas`, `disciplinas`, `espacios_entrenamiento` y `documentación`.
- Manejo estricto de restricciones de duplicidad (Ej. Validación cruzada de la CURP en nivel de base de datos y backend).

---

## 💻 Pila Tecnológica (Tech Stack)

El proyecto está diseñado bajo un enfoque Server-Side Rendering (SSR) robusto:

* **Backend Backend:** `PHP 8+` en un modelo estructurado y seguro utilizando `PDO` para consultas parametrizadas (Evitando SQL Injection).
* **Base de Datos:** Motor `MySQL / MariaDB` mediante diseño normalizado y relacional.
* **Frontend:** Implementado con `HTML5 Semántico`, `CSS3` (vía utilidades como Tailwind CSS mediante CDN) e integraciones con `Vanilla JavaScript` para interactividad rápida.
* **Almacenamiento de Archivos:** Gestión del FileSystem nativo de Unix/Linux para guardar y acceder a comprobantes PDF organizados jerárquicamente por ID.

---

## 🔐 Estándares de Seguridad
1. **Contraseñas Hasheadas:** Uso estricto del algoritmo `BCRYPT` (Vía `password_hash()` de PHP) para nunca almacenar passwords en texto plano.
2. **Control de Sesiones y Roles:** Middleware de comprobación de identidades, evitando el escalado de privilegios entre Entrenadores y el Admin.
3. **Aislamiento en Producción:** Subido a un VPS cloud en una subcarpeta estrictamente segura `(/entrenadores)` y conectada a una nueva base de datos (`entrenadores_db`), separando el entorno general de bases de datos compartidas.
4. **Manejo Dinámico de URL (`BASE_URL`):** Prevención de caídas de rutas al detectar si se aloja en localhost, sub-directorios o la raíz de la web.

---

## 📂 Enlaces y Entregables del Proyecto

- **Sistema en Producción:** [https://tendopos.cloud/entrenadores/index.php](https://tendopos.cloud/entrenadores/index.php)
- **Repositorio Cloud:** [https://github.com/rios0108p/remude/](https://github.com/rios0108p/remude/)
- **Archivo SQL de Estructura:** [municipal_sports_db.sql](./database_dump.sql)

*(La documentación adicional de prototipos y maquetación de UI se presentó externamente en los lineamientos del documento final).*
