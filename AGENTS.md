## example-server

PHP built-in server for browsing Mazer template source and the example gallery.

```bash
composer examples    # starts server on localhost:8300
```

**Routes:**
- `/` → `examples/` gallery index
- `/layouts/` → layout example gallery
- `/mazer/` → `dist/` (mirrors https://zuramai.github.io/mazer/demo/index.html)
- `/assets/` → `dist/assets/` (serves CSS/JS with proper MIME types)
