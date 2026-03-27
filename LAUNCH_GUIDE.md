# Guía de Lanzamiento PaniniFC 🛡️🚀

Sigue estos pasos en el orden exacto para lanzar PaniniFC a producción desde cero y asegurar un despliegue profesional.

---

## ═══════════════════════════════
## FASE 1 — HOSTING (10 min)
## ═══════════════════════════════
- Contratar **Hostinger Business** en [hostinger.es](https://hostinger.es).
- Registrar el dominio **paninifc.com** o **paninifc.es**.
- Acceder al panel de control **hPanel**.

## ═══════════════════════════════
## FASE 2 — SUBIR ARCHIVOS (15 min)
## ═══════════════════════════════
- hPanel → Administrador de Archivos → carpeta `public_html`.
- Subir todo el contenido del proyecto.
- **Verificación Crítica**: 
  - Asegurar que `sw.js` y `manifest.json` están en la raíz (`/public_html`).
  - Asegurar que `index.html` está en la raíz.

## ═══════════════════════════════
## FASE 3 — BASE DE DATOS (5 min)
## ═══════════════════════════════
- hPanel → Bases de Datos MySQL.
- Crear BD: `paninifc_db`.
- Crear usuario: `paninifc_user` con una contraseña fuerte.
- Asignar todos los permisos al usuario.
- Acceder a **phpMyAdmin** → Importar los archivos SQL en orden:
  1. `sql/schema.sql` (Estructura base)
  2. `sql/torneos.sql` (Tablas de torneos)
  3. `sql/indices.sql` (Optimización de rendimiento)

## ═══════════════════════════════
## FASE 4 — ARCHIVO .env (3 min)
## ═══════════════════════════════
Crea un archivo llamado `.env` en la carpeta `api/` con el siguiente contenido:

```env
DB_HOST=localhost
DB_NAME=paninifc_db
DB_USER=paninifc_user
DB_PASS=TU_CONTRASEÑA_AQUÍ

JWT_SECRET=genera_una_cadena_aleatoria_de_64_caracteres
APP_URL=https://paninifc.com

STRIPE_SECRET_KEY=sk_live_XXXX
STRIPE_PUBLIC_KEY=pk_live_XXXX
STRIPE_WEBHOOK_SECRET=whsec_XXXX

ADSENSE_CLIENT=ca-pub-XXXXXXXXXX
ADMIN_PASSWORD=panini_admin_2026
```

## ═══════════════════════════════
## FASE 5 — CRON JOB (2 min)
## ═══════════════════════════════
- hPanel → Cron Jobs → Añadir Nuevo.
- **Comando**: `php /home/USUARIO/public_html/cron/torneos.php`
- **Frecuencia**: Cada minuto o cada 5 minutos (`*/1 * * * *` o `*/5 * * * *`).
- Añadir el header de seguridad en el comando si se lanza vía HTTP, o dejarlo así para ejecución CLI.

## ═══════════════════════════════
## FASE 6 — SSL + STRIPE (5 min)
## ═══════════════════════════════
### SSL:
- hPanel → SSL → Let's Encrypt → Instalar.
- Esperar 2-3 minutos hasta que el HTTPS esté activo.

### Stripe Webhook:
- Ir a [dashboard.stripe.com](https://dashboard.stripe.com) → Developers → Webhooks.
- Añadir endpoint: `https://paninifc.com/api/webhook.php`.
- Eventos a escuchar: `checkout.session.completed` y `customer.subscription.deleted`.
- Copiar el **Signing Secret** y pegarlo en el archivo `.env`.

### Prueba de Pago:
- Usar tarjeta de prueba: `4242 4242 4242 4242`.
- Verificar que las gemas o el estado PRO se actualizan en la cuenta de usuario.

## ═══════════════════════════════
## FASE 7 — CHECKLIST FINAL
## ═══════════════════════════════
- [ ] `https://paninifc.com` carga correctamente con SSL.
- [ ] El registro de nuevos usuarios funciona.
- [ ] El login redirige correctamente al dashboard.
- [ ] La apertura de sobres añade cartas a "Mi Colección".
- [ ] La sección de Torneos muestra la cuenta atrás.
- [ ] En móvil aparece el banner de "Instalar PWA".
- [ ] Los pagos de Stripe añaden gemas correctamente.
- [ ] El Cron Job aparece activo en el registro del servidor.
- [ ] Sin errores rojos en la consola (F12).

## ═══════════════════════════════
## FASE 8 — SEO Y ANALÍTICAS (10 min)
## ═══════════════════════════════
- **Google Search Console**: Añadir propiedad, verificarla y enviar el sitemap.
- **Google Analytics (GA4)**: Insertar el código de seguimiento en el `<head>` de todos los archivos HTML.
- **AdSense**: Solicitar aprobación una vez la web tenga contenido real (1-3 días).

## ═══════════════════════════════
## FASE 9 — LANZAMIENTO EN REDES
## ═══════════════════════════════
### Estrategia de Vídeo (TikTok/Reels/Shorts):
Graba un vídeo corto demostrando:
1. Registro rápido.
2. Apertura de sobres (preferiblemente que salga un ICONO).
3. Muestra de tu equipo titular.
4. Ranking de la liga.

**Texto sugerido:**
> "He construido este juego de cartas de fútbol GRATIS. Sin descargas, solo web: paninifc.com. ¡Dime qué te parece! 👇"

### Grupos de Facebook/Reddit/Discord:
- Publicar en grupos de **FIFA Ultimate Team** y subreddits de fútbol.
- Ser humilde: "He estado meses haciendo esto solo, ¿me dais feedback?".

## ═══════════════════════════════
## FASE 10 — PRIMEROS 30 DÍAS
## ═══════════════════════════════
- **Semana 1**: Corregir bugs reportados y agradecer feedback.
- **Semana 2**: Lanzar "v1.1" con mejoras sugeridas por la comunidad.
- **Semana 3**: Crear un evento limitado (ej: "Fin de semana de Leyendas").
- **Semana 4**: Analizar conversiones en Stripe y ajustar el mercado P2P.

**KPIs Clave**: Usuarios registrados, DAU (usuarios diarios), ingresos y clics en afiliados.

---
PaniniFC &copy; 2026 - ¡A por el éxito! 🏆⚽
