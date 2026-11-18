# 🗺️ Sistema de Actualización Automática de Sitemaps

## ✨ ¿Qué hace?

**Los sitemaps se actualizan AUTOMÁTICAMENTE cada vez que publicás o actualizás un post en el blog.**

No tenés que hacer nada manualmente. El sistema se encarga de todo.

---

## 📋 Archivos generados

Cada vez que publicás un post, el sistema genera/actualiza 4 archivos:

1. **`sitemap.xml`** - Índice principal que lista los 3 sitemaps de idiomas
2. **`sitemap-es.xml`** - Todas las URLs en español
3. **`sitemap-en.xml`** - Todas las URLs en inglés  
4. **`sitemap-br.xml`** - Todas las URLs en portugués

Estos archivos se guardan en la raíz de tu sitio web.

---

## 🎯 ¿Qué incluyen los sitemaps?

Cada sitemap de idioma incluye:

- ✅ Página principal (`/` o `/en/` o `/br/`)
- ✅ Páginas principales (numero-vida, compatibilidad, tarot, etc.)
- ✅ **Todos los posts del blog** (con sus fechas de actualización)
- ✅ Índice del blog (`/blog/`)
- ✅ Páginas legales (privacidad, cookies, términos, etc.)

---

## 🔄 ¿Cuándo se actualizan?

Los sitemaps se regeneran AUTOMÁTICAMENTE:

1. **Cuando publicás un nuevo post** ✅
2. **Cuando actualizás un post existente** ✅
3. **Cuando regenerás todos los archivos del blog** ✅

---

## 🛠️ Regeneración manual (opcional)

Si por alguna razón necesitás regenerar los sitemaps manualmente:

### Opción 1: Desde terminal
```bash
php /blog-system/generate-sitemaps.php
```

### Opción 2: Desde el navegador
Visitá:
```
https://tudominio.com/blog-system/generate-sitemaps.php
```

---

## 📊 Verificar última actualización

La fecha de última actualización se guarda en la base de datos:

```sql
SELECT config_value FROM blog_config WHERE config_key = 'last_sitemap_update';
```

---

## 🔍 ¿Cómo funciona técnicamente?

1. **Cuando publicás un post**, se llama a `FileGenerator->generatePostFiles()`
2. Este método llama a `FileGenerator->updateSitemaps()`
3. Que a su vez instancia `SitemapGenerator` y ejecuta `generateAllSitemaps()`
4. El generador:
   - Consulta la base de datos por todos los posts publicados
   - Arma las URLs de todas las páginas
   - Genera los archivos XML
   - Guarda la fecha de actualización

---

## 📁 Archivos del sistema

- **`blog-system/classes/SitemapGenerator.php`** - Clase principal
- **`blog-system/classes/FileGenerator.php`** - Modificado para llamar al generador
- **`blog-system/generate-sitemaps.php`** - Script manual (opcional)

---

## 🐛 Troubleshooting

### Los sitemaps no se actualizan
1. Verificá que el directorio raíz tenga permisos de escritura
2. Chequeá los logs: `blog-system/logs/` (si existen)
3. Probá la regeneración manual

### Los posts nuevos no aparecen
1. Asegurate que el post esté en estado `published`
2. Verificá que los slugs estén generados para los 3 idiomas
3. Regenerá manualmente los sitemaps

---

## 🎉 ¡Listo!

Ahora cada vez que publiques un post, tus sitemaps se actualizarán automáticamente.

Los buscadores (Google, Bing, etc.) podrán ver tu nuevo contenido más rápido.

---

**Creado el:** $(date +%Y-%m-%d)  
**Por:** Claude Sonnet 4.5
