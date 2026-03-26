# Guía del Sistema de Registro Deportivo Municipal (Bacalar)

Bienvenido al sistema institucional para la gestión de atletas y entrenadores. Esta plataforma está diseñada para centralizar la información deportiva y cumplir con los estándares técnicos estatales (RedCube).

## 1. Flujo de Trabajo (Workflow)

El sistema opera bajo un modelo de **Auto-registro y Validación Institucional**:

1.  **Registro Inicial**: El Entrenador o Deportista se registra proporcionando su CURP. Si no tiene cuenta, el sistema lo guía para crear una.
2.  **Expediente Digital**: El usuario debe completar dos pestañas de información:
    *   **Generales**: Datos de identidad, CURP, RFC, NSS, etc.
    *   **Perfil**: Detalle de adscripción, dirección pormenorizada (Manzana, Lote) y datos de contacto.
3.  **Carga de Documentos**: Una vez guardado el perfil, el sistema solicita los documentos obligatorios (INE, CURP, Acta, etc.) en formato PDF.
4.  **Revisión del Administrador**: El perfil entra en estado **PENDIENTE**. El administrador revisa la información y los documentos desde el panel.
5.  **Validación o Rechazo**:
    *   **Validado**: El expediente se bloquea. Ya no puede ser editado por el usuario para garantizar la integridad de los datos oficiales.
    *   **Rechazo**: Se solicita corrección al usuario. El expediente vuelve a estar abierto para edición.

## 2. Roles del Sistema

*   **Administrador**: Control total. Valida expedientes, descarga archivos ZIP masivos, exporta censos a Excel y gestiona catálogos (Disciplinas, Equipos).
*   **Entrenador**: Registra y gestiona a sus propios atletas. Puede ver el estatus de su equipo y descargar sus fichas técnicas.
*   **Deportista**: Usuario individual que mantiene su propio expediente digital actualizado.

## 3. Herramientas Administrativas Clave

*   **Padrón de Entrenadores**: Lista completa de líderes técnicos con filtros de búsqueda avanzada.
*   **Archivo Digital (Repositorio)**: Explorador de archivos estilo "carpetas" donde puedes navegar por los documentos de cada entrenador y sus atletas sin mezclarlos.
*   **Descarga ZIP**: Desde el repositorio o la lista de entrenadores, puedes descargar TODA la documentación de un equipo completo en un solo clic.
*   **Exportación Excel/PDF**: Genera reportes instantáneos para auditorías estatales o municipales.

## 4. Preguntas Frecuentes (FAQ)

*   **¿Por qué no puedo editar mi perfil?**
    Si su estatus es "Validado" o "Rechazado", el sistema bloquea los cambios. Si necesita corregir algo, contacte al administrador para que cambie su estatus a "Revisión".
*   **¿Cómo busco a un atleta específico?**
    Utilice la barra de búsqueda en el "Censo de Atletas". Puede buscar por Nombre, CURP o Disciplina.
*   **¿Qué significan los colores de estatus?**
    *   🟢 **Validado**: Expediente oficial y correcto.
    *   🟡 **Revisión**: Falta algún documento o dato.
    *   ⚪ **Pendiente**: Registrado pero no revisado por admin.
    *   🔴 **Rechazado**: El trámite no procede o requiere cambios mayores.

---
*Bacalar - Dirección de Deportes*
