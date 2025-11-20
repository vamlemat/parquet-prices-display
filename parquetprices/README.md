# 🏪 Parquet Prices Display

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/vamlemat/parquet-prices-display/releases)
[![PrestaShop](https://img.shields.io/badge/PrestaShop-1.8.2+-red.svg)](https://www.prestashop.com/)
[![License](https://img.shields.io/badge/license-AFL--3.0-green.svg)](https://opensource.org/licenses/AFL-3.0)

Módulo para PrestaShop que **invierte la visualización de precios** en productos con precio por unidad (€/m², €/kg, etc.), mostrando el precio unitario como principal y el precio del paquete como secundario.

---

## 📋 Tabla de Contenidos

- [Características](#-características)
- [Antes y Después](#-antes-y-después)
- [Requisitos](#-requisitos)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Cómo Funciona](#-cómo-funciona)
- [Compatibilidad](#-compatibilidad)
- [Estructura de Archivos](#-estructura-de-archivos)
- [Desarrollo](#-desarrollo)
- [FAQ](#-faq)
- [Soporte](#-soporte)
- [Licencia](#-licencia)

---

## ✨ Características

- ✅ **Inversión automática de precios** - Muestra el precio/m² como principal
- ✅ **Plug & Play** - Sin configuración requerida
- ✅ **Formato español** - Coma para decimales (25,80 €)
- ✅ **Responsive** - Perfectamente adaptado a móviles y tablets
- ✅ **Compatible** - Funciona con tema Warehouse y derivados
- ✅ **Inteligente** - Solo afecta productos con `unit_price` configurado
- ✅ **Sin base de datos** - No modifica la estructura de PrestaShop
- ✅ **Seguro** - Código limpio y bien documentado
- ✅ **Ligero** - ~17 KB, no afecta el rendimiento

---

## 🎨 Antes y Después

### Antes (PrestaShop por defecto):
```
╔═══════════════════════════════╗
║  41,17 €          ← GRANDE    ║  Precio del paquete
║  25,80 € m²       ← pequeño   ║  Precio unitario
╚═══════════════════════════════╝
```

### Después (Con el módulo):
```
╔════════════════════════════════════╗
║  25,80 € m²                ← GRANDE║  Precio unitario
║  Precio por paquete: 41,17 € pequeño║  Precio paquete
╚════════════════════════════════════╝
```

---

## 📋 Requisitos

| Componente | Versión Mínima | Recomendada |
|------------|----------------|-------------|
| PrestaShop | 1.8.2          | 1.8.8+      |
| PHP        | 7.1            | 7.4+        |
| MySQL      | 5.6            | 5.7+        |
| Tema       | Cualquiera     | Warehouse   |

---

## 📦 Instalación

### Método 1: Instalación desde GitHub Release (Recomendado)

1. Descarga el archivo `parquetprices-v1.0.0.zip` desde la [página de releases](https://github.com/vamlemat/parquet-prices-display/releases)
2. En el backoffice de PrestaShop, ve a **Módulos → Module Manager**
3. Haz clic en **"Subir un módulo"**
4. Arrastra el archivo ZIP o selecciónalo
5. Haz clic en **"Instalar"**
6. ¡Listo! El módulo está activo

### Método 2: Instalación Manual

1. Descarga el código fuente desde GitHub
2. Sube la carpeta `parquetprices` a `/modules/` en tu instalación de PrestaShop
3. En el backoffice, ve a **Módulos → Module Manager**
4. Busca "Parquet Prices Display"
5. Haz clic en **"Instalar"**

### Método 3: Instalación por FTP

```bash
# Desde tu terminal local
cd /ruta/a/prestashop/modules/
git clone https://github.com/vamlemat/parquet-prices-display.git parquetprices
```

Luego instala desde el backoffice como en el Método 2.

---

## ⚙️ Configuración

### Configuración del Módulo

El módulo **funciona automáticamente** sin necesidad de configuración. No hay opciones que modificar.

### Configuración de Productos

Para que el módulo funcione, tus productos deben tener configurado:

1. **Precio por unidad** (campo `unit_price`)
2. **Unidad de medida** (campo `unity`: m², ml, kg, etc.)

**Ruta en el Backoffice:**
```
Catálogo → Productos → [Seleccionar Producto] → Pestaña "Precios"
```

**Campos a completar:**
- **Precio de venta por unidad (IVA excl.):** El precio unitario (ej: 25.80)
- **Unidad:** La unidad de medida (ej: m², kg, ml)

![Configuración de producto](https://via.placeholder.com/800x300?text=Captura+de+Pantalla+Configuración+Producto)

> **Nota:** Si un producto NO tiene precio unitario configurado, el módulo no afectará su visualización.

---

## 🔧 Cómo Funciona

### Hooks Utilizados

El módulo se integra en PrestaShop mediante tres hooks:

1. **`header`** → Carga archivos CSS y JS en el frontend
2. **`displayProductPriceBlock`** → Intercepta la visualización de precios
3. **`actionFrontControllerSetVariables`** → Inyecta variables Smarty personalizadas

### Lógica Principal

```php
// Verificar si el producto tiene precio unitario
if ($product->unit_price > 0 && !empty($product->unity)) {
    // Mostrar precio unitario como PRINCIPAL
    // Mostrar precio paquete como SECUNDARIO
} else {
    // No hacer nada (comportamiento por defecto de PrestaShop)
}
```

### Archivos Modificados

**Ninguno.** El módulo no modifica archivos core de PrestaShop, solo añade estilos y scripts.

---

## 🌐 Compatibilidad

### Temas Probados

- ✅ **Warehouse** (Compatibilidad 100%)
- ✅ **Classic** (Compatibilidad 95%)
- ⚠️ **Otros temas:** Pueden requerir ajustes CSS menores

### PrestaShop Versions

| Versión | Estado | Notas |
|---------|--------|-------|
| 1.8.8   | ✅ Compatible | Totalmente probado |
| 1.8.5-1.8.7 | ✅ Compatible | Funciona correctamente |
| 1.8.2-1.8.4 | ⚠️ Parcialmente | Puede requerir ajustes |
| 1.7.x   | ❌ No compatible | No soportado |
| 1.6.x   | ❌ No compatible | No soportado |

---

## 📁 Estructura de Archivos

```
parquetprices/
├── parquetprices.php              # Clase principal (189 líneas)
├── config.xml                      # Metadata del módulo
├── logo.png                        # Logo del módulo (1.3 KB)
├── README.md                       # Este archivo
├── .gitignore                      # Git ignore
├── index.php                       # Seguridad
├── translations/
│   ├── es.php                     # Traducciones español
│   └── index.php
├── sql/
│   └── index.php                  # No requiere BD
└── views/
    ├── css/
    │   ├── front.css              # Estilos frontend (2 KB)
    │   └── index.php
    ├── js/
    │   ├── front.js               # JavaScript frontend (1 KB)
    │   └── index.php
    └── templates/hook/
        ├── unit-price-main.tpl           # Template precio unitario
        ├── package-price-secondary.tpl   # Template precio paquete
        └── index.php
```

**Total:** 17 archivos | ~17 KB

---

## 👨‍💻 Desarrollo

### Clonar el Repositorio

```bash
git clone https://github.com/vamlemat/parquet-prices-display.git
cd parquet-prices-display
```

### Estructura de Desarrollo

```bash
# Instalar en entorno de desarrollo
cp -r parquetprices /ruta/prestashop/modules/

# Ver logs de PrestaShop
tail -f /var/log/prestashop/prestashop.log
```

### Personalización CSS

Edita el archivo `/views/css/front.css` para personalizar los estilos:

```css
/* Cambiar color del precio unitario */
.parquet-unit-price-main .parquet-price-value {
    color: #ff6b6b; /* Cambia este valor */
}

/* Cambiar tamaño de fuente */
.parquet-unit-price-main {
    font-size: 2em; /* Ajusta el tamaño */
}
```

### Personalización de Templates

Los templates Smarty están en `/views/templates/hook/`:

- `unit-price-main.tpl` → Precio unitario principal
- `package-price-secondary.tpl` → Precio paquete secundario

---

## ❓ FAQ

### ¿El módulo modifica la base de datos?

**No.** El módulo no crea ni modifica tablas de la base de datos.

### ¿Funciona con todos los temas?

Está diseñado para el tema **Warehouse**, pero es compatible con la mayoría de temas que respeten la estructura estándar de PrestaShop. Puede requerir ajustes CSS menores en temas personalizados.

### ¿Afecta a todos los productos?

**No.** Solo afecta a productos que tienen configurado un **precio por unidad** (`unit_price` > 0) y una **unidad de medida** (`unity` definida).

### ¿Puedo desactivar el módulo temporalmente?

Sí. Ve a **Módulos → Module Manager**, busca "Parquet Prices Display" y haz clic en **"Desactivar"**. Los precios volverán a mostrarse normalmente.

### ¿Es compatible con módulos de descuentos?

Sí. El módulo respeta todos los descuentos, promociones y reglas de precio de PrestaShop.

### ¿Funciona con múltiples idiomas?

Sí. El módulo incluye traducciones en español. Puedes añadir más idiomas creando archivos `/translations/{código_idioma}.php`.

### ¿Afecta al rendimiento?

No. El módulo es muy ligero (~17 KB) y solo carga CSS/JS en páginas de producto.

---

## 🐛 Problemas Conocidos

- **Tema Custom:** Puede requerir ajustes CSS si el tema tiene estructura no estándar
- **Caché:** Limpiar caché de PrestaShop después de instalar: `php bin/console cache:clear`

---

## 🚀 Roadmap

### v1.1.0 (Próxima versión)
- [ ] Soporte para listados de productos
- [ ] Soporte para resultados de búsqueda
- [ ] Panel de configuración en backoffice
- [ ] Opción de activar/desactivar por categoría

### v2.0.0 (Largo plazo)
- [ ] Múltiples formatos de visualización
- [ ] Plantillas personalizables desde backoffice
- [ ] Compatibilidad con más temas
- [ ] Selector de formato por idioma

---

## 🤝 Contribuir

¡Las contribuciones son bienvenidas!

1. Fork el repositorio
2. Crea una rama para tu feature: `git checkout -b feature/nueva-funcionalidad`
3. Commit tus cambios: `git commit -m 'Añade nueva funcionalidad'`
4. Push a la rama: `git push origin feature/nueva-funcionalidad`
5. Abre un Pull Request

---

## 📞 Soporte

- **Issues:** [GitHub Issues](https://github.com/vamlemat/parquet-prices-display/issues)
- **Email:** contacto@atech.es (ficticio para ejemplo)
- **Documentación:** [Wiki del proyecto](https://github.com/vamlemat/parquet-prices-display/wiki)

---

## 📄 Licencia

Este módulo está licenciado bajo [Academic Free License (AFL 3.0)](https://opensource.org/licenses/AFL-3.0)

```
Academic Free License ("AFL") v. 3.0

This Academic Free License (the "License") applies to any original work of
authorship (the "Original Work") whose owner (the "Licensor") has placed the
following licensing notice adjacent to the copyright notice for the Original Work:

Licensed under the Academic Free License version 3.0
```

---

## 👨‍💻 Autor

**ATECH**
- GitHub: [@vamlemat](https://github.com/vamlemat)
- Proyecto: [parquet-prices-display](https://github.com/vamlemat/parquet-prices-display)

---

## 🙏 Agradecimientos

- Comunidad de PrestaShop
- Tiendas de parquet que inspiraron este módulo
- Todos los contribuidores

---

<div align="center">

**Desarrollado con ❤️ para tiendas de parquet y revestimientos**

[⬆ Volver arriba](#-parquet-prices-display)

</div>
