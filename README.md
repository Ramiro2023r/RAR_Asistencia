# 🕒 RaR Asistencia

![PHP Version](https://img.shields.io/badge/php-%3E%3D8.1-blue.svg)
![CakePHP](https://img.shields.io/badge/CakePHP-5.1-red.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)
![WebAuthn](https://img.shields.io/badge/Security-WebAuthn-orange.svg)

**RaR Asistencia** es un sistema profesional de gestión de asistencia de personal diseñado con un enfoque en la seguridad, precisión y cumplimiento legal (Perú). Utiliza tecnologías de vanguardia como biometría WebAuthn y geofencing para garantizar que los registros sean auténticos y ocurran en el lugar de trabajo.
Prototipo:
<img width="1910" height="740" alt="image" src="https://github.com/user-attachments/assets/6a9cffe2-088f-4192-a1e8-2b8ef748fd29" />
<img width="1919" height="844" alt="image" src="https://github.com/user-attachments/assets/600a0117-4627-45e4-a6bd-843cacd7e511" />
<img width="1905" height="853" alt="image" src="https://github.com/user-attachments/assets/df72bb21-2b67-4120-85b4-b294260d6b5a" />
<img width="1912" height="857" alt="image" src="https://github.com/user-attachments/assets/03363660-5569-4672-9f11-9f6bfb9004c9" />


## 🚀 Funcionalidades Principales

- **🛡️ Biometría WebAuthn**: Registro y marcado seguro mediante **FaceID, TouchID o Windows Hello**. Sin contraseñas, solo biometría pura de nivel empresarial.
- **📍 Geofencing Inteligente**: Validación de ubicación en tiempo real mediante coordenadas GPS y radios de acción personalizables por empresa o sucursal.
- **📸 Marcado Fotográfico**: Opción de marcado con captura de foto en tiempo real y verificación de DNI para dispositivos sin biometría.
- **⚖️ Integración SUNAT**: Conectividad mediante Greenter para el seguimiento de normativas laborales peruanas.
- **📅 Gestión de Horarios**: 
    - Asignación de turnos dinámicos.
    - Cálculo automático de tardanzas basado en minutos de tolerancia.
    - Registro histórico detallado.
- **📊 Reportes Avanzados**: Exportación de asistencias a formatos **XLSX (Excel)** y **PDF** con filtros por fecha y trabajador.
- **🏢 Multi-empresa**: Estructura preparada para manejar múltiples razones sociales y sedes de manera independiente.

## 🛠️ Stack Tecnológico

- **Vuelos**: [CakePHP 5.1](https://cakephp.org) (PHP Framework).
- **Core**: PHP 8.1+.
- **Base de Datos**: MySQL / MariaDB.
- **Seguridad**: `lbuchs/WebAuthn` para autenticación sin contraseña.
- **Integración Tributaria**: `Greenter` (SUNAT).
- **Ofimática**: `PhpSpreadsheet` y `Dompdf`.
- **Frontend**: CakePHP View Templates con diseño responsivo.

## ⚙️ Instalación

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/L9TDeveloper/rar-asistencia.git
   cd rar-asistencia
   ```

2. **Instalar dependencias:**
   ```bash
   composer install
   ```

3. **Configurar Base de Datos:**
   - Copia `config/app_local.example.php` a `config/app_local.php`.
   - Configura tus credenciales en el array `Datasources`.

4. **Ejecutar Migraciones:**
   ```bash
   bin/cake migrations migrate
   ```

5. **Lanzar Servidor:**
   ```bash
   bin/cake server
   ```

## 📋 Uso

- **Administrador**: Accede al Dashboard para gestionar empresas, ubicaciones y consultar reportes.
- **Trabajador**: 
    1. Vincula tu dispositivo biométrico en el perfil.
    2. Usa la opción "Marcar Asistencia" permitiendo el uso de GPS.
    3. Selecciona tu método de marcado (Biométrico o Foto).

## 🤝 Créditos

Desarrollado con ❤️ por **[L9TDeveloper](https://github.com/L9TDeveloper)**.

---
© 2026 RaR Asistencia - Soluciones de Gestión de Personal.
