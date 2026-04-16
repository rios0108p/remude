# Sistema de Registro de Entrenadores y Atletas (Bacalar)

El **Sistema de Registro Técnico y Censo Deportivo** es una plataforma institucional diseñada y desarrollada para la gestión eficiente de entrenadores, atletas, disciplinas e infraestructura deportiva en el municipio de Bacalar, Quintana Roo. Este proyecto es parte integral de la **Estadía Profesional**, con el objetivo de modernizar, estructurar y salvaguardar los registros del deporte municipal.

## 🚀 Características Principales

- **Gestión de Entrenadores:** Registro, autenticación y panel de control para administradores de áreas deportivas.
- **Censo de Deportistas:** Módulo para la captura de expedientes, incluyendo la carga de documentos PDF (Acta de Nacimiento, CURP, INE, Certificado Médico).
- **Control de Infraestructura:** Registro de espacios y sedes de entrenamiento.
- **Roles y Permisos:** Panel maestro para la Dirección de Deportes (`admin`) y vistas aisladas por entrenador (`entrenador`).
- **Arquitectura Segura y Offline-First:** Implementación optimizada y separada de aplicaciones externas (POS/Inventario).

## 💻 Entorno de Producción
El sistema ha sido desplegado exitosamente en su respectivo VPS independiente de sistemas preexistentes, manteniéndose interconectado en un entorno cloud:
* **URL Pública:** [https://tendopos.cloud/entrenadores/](https://tendopos.cloud/entrenadores/)

## 🛠️ Tecnologías Empleadas

- **Backend:** PHP 8+, PDO (MySQL)
- **Base de Datos:** Relacional - MySQL / MariaDB
- **Frontend:** Vanilla JS, CSS y utilidades modernas
- **Diseño UI:** Estilos exclusivos y adaptados a normativas del Municipio de Bacalar.
- **Despliegue:** Nodos SSH, Cloud VPS, Secure SFTP.

## 📦 Repositorio y Entregables

A continuación se listan los recursos principales y links que conforman la documentación final del proyecto:

1. **Base de Datos (SQL):** [municipal_sports_db.sql](./database_dump.sql) *(disponible en la raíz del repositorio)*
2. **Repositorio Principal:** [https://github.com/rios0108p/remude.git](https://github.com/rios0108p/remude.git)
3. **Plataforma en Producción:** [Acceso al Sistema](https://tendopos.cloud/entrenadores/index.php)

> **Nota para Evaluadores / Estadía Profesional:** Los enlaces al prototipo de diseño (Figma), documento final de estadía (PDF) y presentación final (Slides) se anexan externamente según las estipulaciones académicas correspondientes, por motivos de privacidad estudiantil.

---
*Desarrollado para la Dirección de Deportes del Municipio de Bacalar.*
