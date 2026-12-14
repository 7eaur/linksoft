# سجل التعديلات الهندسي التفصيلي — Linksoft

**المرجع المركزي:** هذا الملف في فرع `docs/change-history`. يُحدّث بعد كل تعديل، سواء نفذه ChatGPT أو Railway Agent أو Work أو المطور. التاريخ UTC، والأرقام داخل @@ من Git نفسه. المسارات بالنسبة لجذر المستودع. لا تُنسخ كلمات مرور أو مفاتيح أو بيانات عملاء هنا. لا يُعد اختبارٌ ناجحًا إلا بدليل. هذا سجل تغييرات، لا تحليل هندسي شامل.

## قواعد إلزامية للتحديث

- رقم متسلسل وتاريخ UTC، المنفذ الفعلي (لا يُستنتج من حساب Git وحده)، سبب التعديل، الفرع، الالتزام والأب، أسماء الملفات، شرح كل كتلة وأسطرها، الفرق قبل/بعد حرفيًا مع حجب أي أسرار، أثر البيانات والواجهة والأمان، اختبار ونتيجة، نشر أو عدم نشر، مخاطر وخطة تراجع.
- للمهمات الكبيرة: أضف كل commit لا ملخصًا عامًا، وسجل العمليات خارج Git (إعدادات Railway/DB ونتائجها) مع أسماء المتغيرات فقط. سجل المحاولات الفاشلة والقرارات والقيود. لا تعِد كتابة التاريخ؛ أضف تصحيحًا جديدًا. اربط تقرير المهمة بمدخل السجل. لا تعتبر وجود الخطة تنفيذًا.
- قبل إغلاق كل مهمة، اقرأ أحدث سجل وأضف المدخل، ثم ادفع commit توثيق إلى هذا الفرع دون دمج تلقائي إلى الإنتاج. لا تحذف عمل الآخرين. عند تعارض الكتابة أعد قراءة السجل. روابط Git هي المرجع للفرق الأصلي؛ لا تضف التزام التوثيق ذاته مرارًا بلا نهاية.
- التراجع: راجع الأثر، واعكس الالتزام المحدد على فرعه بعد اختبار التبعيات؛ للبيانات والإعدادات استخدم نسخة احتياطية وخطة استرجاع منفصلة. لا تستخدم force push أو استيراد SQL فوق بيانات حية.

## 00 — المصدر الأساسي

- 2026-11-28: الالتزام الأول 13673488a898a0e89bad8534da695c8617348651. الأصل التجاري Gamers Arena مرفوع في Release v1.0.0. حجم ZIP 188852675 بايت، SHA-256 `64d170dfb373cd990837f0d3cf35289c74cb013d6d9100682fde04c8082559aa`.
- الاستيراد في [953056b](https://github.com/7eaur/linksoft/commit/953056b3cd9f4019e8f3847be2dc175994b5c830)، 2026-11-28 19:27:21 UTC، المنفذ GitHub Actions بتوجيه ChatGPT. 54,227 ملفًا بحسب سجل المهمة؛ المصدر في project/project وSQL في project/SQL/install.sql. هذا استيراد الملفات الأصلية وليس تعديلًا يدويًا لكل سطر. لا يُعاد نسخ عشرات آلاف الملفات هنا؛ الفرق الكامل في الالتزام نفسه. الأصل باقٍ في Release. المستودع عام؛ يجب معالجة مخاطر نشر المصدر والاعتمادات الأصلية قبل الإنتاج، وعزل الملف من Docker ليس حذفًا من Git.

## التعديلات البرمجية الموثقة

### 01 — إنشاء أداة استيراد الإصدار

- التاريخ: 2026-11-28T19:26:36Z
- المنفذ: ChatGPT
- الفرع: `main`
- الالتزام: [d1877a8](https://github.com/7eaur/linksoft/commit/d1877a8878ac3a66b76a1b6726f173f13bb89cc1)؛ الأب: `13673488a898a0e89bad8534da695c8617348651`
- شرح الأسطر: الأسطر 1–10: تعريف Workflow يدوي بصلاحية كتابة محتوى GitHub، Ubuntu ومهلة 20 دقيقة. 11–18: تنزيل ZIP من Release v1.0.0 والتحقق من SHA-256. 19–38: منع الكتابة فوق project وفحص المسارات المطلقة و.. و.git والروابط الرمزية ثم استخراج الملفات. 39–43: رفض الملفات فوق الحد الوقائي. 44–52: إعداد هوية GitHub Actions وإضافة الملفات قسريًا والرفع إلى main.
- نتيجة الاختبار/الحالة: نُفذ الاستيراد بعد تعديل الالتزام التالي؛ لا يوجد تشغيل ناجح مستقل لهذا الالتزام.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `.github/workflows/import-release.yml`

الحالة: added؛ إضافة 52، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,52 @@
+name: Import original release archive
+on:
+  workflow_dispatch:
+permissions:
+  contents: write
+jobs:
+  import:
+    runs-on: ubuntu-latest
+    timeout-minutes: 20
+    steps:
+      - uses: actions/checkout@v4
+      - name: Download and safely unpack archive
+        env:
+          GH_TOKEN: ${{ github.token }}
+        run: |
+          set -euo pipefail
+          archive="$RUNNER_TEMP/original.zip"
+          gh release download v1.0.0 --repo "$GITHUB_REPOSITORY" --pattern 'gamers-arena-digital-online-game-store-game-top-up-voucher-gamer-id-selling-tools.zip' --output "$archive"
+          echo "64d170dfb373cd990837f0d3cf35289c74cb013d6d9100682fde04c8082559aa  $archive" | sha256sum -c -
+          python - "$archive" <<'PY'
+          import pathlib, stat, sys, zipfile, shutil
+          root = pathlib.Path("project").resolve()
+          if root.exists():
+              raise SystemExit("project directory already exists; refusing to overwrite.")
+          root.mkdir()
+          with zipfile.ZipFile(sys.argv[1]) as z:
+              for item in z.infolist():
+                  p = pathlib.PurePosixPath(item.filename)
+                  if p.is_absolute() or ".." in p.parts or ".git" in p.parts or "\\" in item.filename or stat.S_ISLNK(item.external_attr >> 16):
+                      raise SystemExit("Unsafe ZIP entry; no import committed.")
+                  target = root.joinpath(*p.parts)
+                  if item.is_dir():
+                      target.mkdir(parents=True, exist_ok=True)
+                  else:
+                      target.parent.mkdir(parents=True, exist_ok=True)
+                      with z.open(item) as src, target.open("wb") as dst:
+                          shutil.copyfileobj(src, dst)
+          print("Extracted", sum(p.is_file() for p in root.rglob("*")), "files")
+          PY
+          find project -type f -size +99M -print
+          if find project -type f -size +99M -print -quit | grep -q .; then
+            echo 'At least one file needs separate handling; no files committed.'
+            exit 1
+          fi
+      - name: Commit and push extracted files
+        run: |
+          set -euo pipefail
+          git config user.name 'github-actions[bot]'
+          git config user.email '41898282+github-actions[bot]@users.noreply.github.com'
+          git add -f -- project
+          git commit -m 'Import original Gamers Arena project archive'
+          git push origin HEAD:main
````

### 02 — تشغيل الاستيراد وتوسيع الأرشيفات المتداخلة

- التاريخ: 2026-11-28T19:26:55Z
- المنفذ: ChatGPT
- الفرع: `main`
- الالتزام: [5630059](https://github.com/7eaur/linksoft/commit/5630059a0b898ca1a859e4ae6a1e5f57ff591c1e)؛ الأب: `d1877a8878ac3a66b76a1b6726f173f13bb89cc1`
- شرح الأسطر: الأسطر الجديدة 4–6: تشغيل تلقائي عند تغيير ملف Workflow على main. 26–39: نقل فك الضغط إلى دالة extract قابلة لإعادة الاستخدام مع الإبقاء على فحص السلامة. 40–59: توسيع ملفات ZIP المتداخلة حتى ثلاث دورات وبعمق مسار محدود؛ تخطي المجلدات المستخرجة وحذف النسخة المتداخلة من شجرة الاستيراد فقط إذا تجاوزت حد GitHub، مع الاحتفاظ بأصل الإصدار. بقية السطور تستمر في التحقق ثم الرفع.
- نتيجة الاختبار/الحالة: GitHub Actions run 46181227312 نجح، وأنتج استيراد المصدر في الالتزام 953056b.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `.github/workflows/import-release.yml`

الحالة: modified؛ إضافة 24، حذف 1. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -1,6 +1,9 @@
 name: Import original release archive
 on:
   workflow_dispatch:
+  push:
+    branches: [main]
+    paths: ['.github/workflows/import-release.yml']
 permissions:
   contents: write
 jobs:
@@ -23,7 +26,9 @@ jobs:
           if root.exists():
               raise SystemExit("project directory already exists; refusing to overwrite.")
           root.mkdir()
-          with zipfile.ZipFile(sys.argv[1]) as z:
+          def extract(archive, root):
+            root.mkdir(parents=True, exist_ok=True)
+            with zipfile.ZipFile(archive) as z:
               for item in z.infolist():
                   p = pathlib.PurePosixPath(item.filename)
                   if p.is_absolute() or ".." in p.parts or ".git" in p.parts or "\\" in item.filename or stat.S_ISLNK(item.external_attr >> 16):
@@ -35,6 +40,24 @@ jobs:
                       target.parent.mkdir(parents=True, exist_ok=True)
                       with z.open(item) as src, target.open("wb") as dst:
                           shutil.copyfileobj(src, dst)
+          extract(sys.argv[1], root)
+          # Distribution ZIPs sometimes contain additional source archives.
+          # Preserve original nested ZIPs unless they exceed GitHub's file limit.
+          for depth in range(3):
+              candidates = [p for p in root.rglob("*") if p.is_file() and p.suffix.lower() == ".zip" and len(p.relative_to(root).parts) <= 4]
+              if not candidates:
+                  break
+              expanded = 0
+              for p in candidates:
+                  dest = p.with_name(p.stem + "_extracted")
+                  if dest.exists():
+                      continue
+                  extract(p, dest)
+                  if p.stat().st_size >= 100 * 1024 * 1024:
+                      p.unlink()
+                  expanded += 1
+              if not expanded:
+                  break
           print("Extracted", sum(p.is_file() for p in root.rglob("*")), "files")
           PY
           find project -type f -size +99M -print
````

### 03 — تهيئة تشغيل Laravel على Railway

- التاريخ: 2026-11-28T19:51:31Z
- المنفذ: ChatGPT
- الفرع: `railway-deployment`
- الالتزام: [ad3d685](https://github.com/7eaur/linksoft/commit/ad3d6854febe5f5c1e68cab5fdf057027f113901)؛ الأب: `953056b3cd9f4019e8f3847be2dc175994b5c830`
- شرح الأسطر: ‎.dockerignore (1–8): عزل Git ووثائق الحزمة وملفات بيئة/اعتمادات محددة وسجلات من صورة Docker، دون حذفها من المستودع. Dockerfile: 1–2 صورة PHP 8.2 Apache وإضافات ومكتبات النظام وrewrite/headers؛ 3–8 نسخ Composer والمصدر وSQL وإعداد Apache وسكربت البدء؛ 9 إنشاء جذر ويب محدود، ملفات healthz وواجهة index، روابط الأصول، تنظيف كاش الإعدادات وفحص توافق Composer؛ 10–12 منفذ 8080 وأمر البدء. apache.conf: 1–13 جذر ويب محدود ومصادقة معاينة ومنع الملفات المخفية ومسار النسخ؛ 14–17 تمرير الطلبات الديناميكية لـLaravel؛ 18–24 منع امتدادات حساسة؛ 25–30 healthz عام ومنع الفهرسة وسجلات. start.sh: 1–10 تحقق متغيرات الاتصال وانتظار DB؛ 11–18 استيراد مرة واحدة عند صفر جداول فقط وتعيين كلمة إدارة من متغير بيئي وتعطيل بوابات الدفع والسحب والتسجيل والتنبيهات ثم التحقق من 59 جدولًا على الأقل؛ 19–31 تخزين دائم ونسخ البذور أول مرة وروابط رمزية وملكية؛ 32–39 مجلدات Laravel ومصادقة المعاينة ومنفذ Apache والتشغيل.
- نتيجة الاختبار/الحالة: أول نشر فشل في تجميع xmlreader؛ لا يُعد الإصدار ناجحًا بمفرده. ملاحظة: تحقق 59 جدولًا حد أدنى وليس مطابقة بنيوية كاملة.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `.dockerignore`

الحالة: added؛ إضافة 8، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,8 @@
+.git
+.github
+project/Documentation
+project/project/.env
+project/project/firebase-service.json
+project/project/main-cedar-391910-cd7c5ebfdd8b.json
+project/project/assets/main-cedar-391910-cd7c5ebfdd8b.json
+project/project/storage/logs/*
````

#### `Dockerfile`

الحالة: added؛ إضافة 12، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,12 @@
+FROM php:8.2-apache
+RUN apt-get update && apt-get install -y --no-install-recommends libfreetype6-dev libjpeg62-turbo-dev libpng-dev libzip-dev libonig-dev libxml2-dev libcurl4-openssl-dev libicu-dev default-mysql-client apache2-utils ca-certificates unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j2 pdo_mysql gd zip mbstring bcmath intl curl xml simplexml xmlreader xmlwriter dom soap ftp exif pcntl && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
+COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
+WORKDIR /app
+COPY project/project/ /app/
+COPY project/SQL/install.sql /opt/linksoft/install.sql
+COPY railway/apache.conf /etc/apache2/sites-available/000-default.conf
+COPY railway/start.sh /usr/local/bin/linksoft-start
+RUN chmod +x /usr/local/bin/linksoft-start && rm -f /app/.env /app/firebase-service.json /app/main-cedar-391910-cd7c5ebfdd8b.json /app/assets/main-cedar-391910-cd7c5ebfdd8b.json /app/bootstrap/cache/config.php /app/bootstrap/cache/routes*.php && mkdir -p /app/storage/framework/{cache,sessions,views} /app/storage/logs /app/bootstrap/cache /var/www/linksoft-public && mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views && cp -a /app/assets/upload /opt/linksoft/upload-seed && ln -s /app/assets /var/www/linksoft-public/assets && ln -s /app/firebase-messaging-sw.js /var/www/linksoft-public/firebase-messaging-sw.js && printf '%s\n' '<?php require "/app/index.php";' > /var/www/linksoft-public/index.php && printf 'ok\n' > /var/www/linksoft-public/healthz && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/assets/upload && composer check-platform-reqs --no-dev
+ENV PORT=8080
+EXPOSE 8080
+CMD ["/usr/local/bin/linksoft-start"]
````

#### `railway/apache.conf`

الحالة: added؛ إضافة 31، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,31 @@
+<VirtualHost *:8080>
+    DocumentRoot /var/www/linksoft-public
+    DirectoryIndex index.php
+    <Directory /var/www/linksoft-public>
+        Options -Indexes +FollowSymLinks
+        AllowOverride None
+        AuthType Basic
+        AuthName "Linksoft private test"
+        AuthUserFile /etc/apache2/linksoft.htpasswd
+        Require valid-user
+        RewriteEngine On
+        RewriteRule "(^|/)\." - [F,L]
+        RewriteRule "^download-database(?:/|$)" - [F,L,NC]
+        RewriteCond %{REQUEST_FILENAME} !-f
+        RewriteCond %{REQUEST_FILENAME} !-d
+        RewriteRule ^ index.php [L]
+    </Directory>
+    <Directory /var/www/linksoft-public/assets>
+        Options -Indexes +FollowSymLinks
+        AllowOverride None
+        <FilesMatch "(?i)\.(?:php[0-9]*|phtml|phar|cgi|pl|sh|env|json|sql|log|ini|bak|zip|tar|gz|yml|yaml|pem|key|txt|csv)$">
+            Require all denied
+        </FilesMatch>
+    </Directory>
+    <LocationMatch "^/healthz$">
+        Require all granted
+    </LocationMatch>
+    Header always set X-Robots-Tag "noindex, nofollow"
+    ErrorLog /dev/stderr
+    CustomLog /dev/stdout combined
+</VirtualHost>
````

#### `railway/start.sh`

الحالة: added؛ إضافة 39، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,39 @@
+#!/bin/sh
+set -eu
+cd /app
+: "${DB_HOST:?}" "${DB_DATABASE:?}" "${DB_USERNAME:?}" "${DB_PASSWORD:?}" "${APP_KEY:?}" "${PREVIEW_PASSWORD:?}" "${INITIAL_ADMIN_PASSWORD:?}"
+export MYSQL_PWD="$DB_PASSWORD"
+mysql_cmd() { mysql --protocol=TCP -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" "$DB_DATABASE" "$@"; }
+i=0
+until mysql_cmd -N -e 'SELECT 1' >/dev/null 2>&1; do
+  i=$((i+1)); [ "$i" -lt 60 ] || { echo "Database connection timeout"; exit 1; }; sleep 2
+done
+tables=$(mysql_cmd -N -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
+if [ "$tables" = "0" ]; then
+  mysql_cmd < /opt/linksoft/install.sql
+  php -r '$pdo=new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"),getenv("DB_USERNAME"),getenv("DB_PASSWORD"),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); $pdo->prepare("UPDATE admins SET password=?, remember_token=NULL")->execute([password_hash(getenv("INITIAL_ADMIN_PASSWORD"), PASSWORD_BCRYPT)]); $pdo->exec("UPDATE gateways SET status=0"); $pdo->exec("UPDATE payout_methods SET is_active=0"); $pdo->exec("UPDATE basic_controls SET registration=0,push_notification=0,email_notification=0,sms_notification=0");'
+  echo "Initial database imported; demo admin passwords reset and external payments disabled."
+fi
+tables=$(mysql_cmd -N -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
+[ "$tables" -ge 59 ] || { echo "Database incomplete; refusing to serve"; exit 1; }
+echo "Database tables: $tables"
+unset MYSQL_PWD
+if [ -d /data ]; then
+  mkdir -p /data/uploads /data/storage
+  if [ ! -e /data/.seeded ]; then
+    cp -an /opt/linksoft/upload-seed/. /data/uploads/
+    cp -an /app/storage/. /data/storage/
+    touch /data/.seeded
+  fi
+  rm -rf /app/assets/upload /app/storage
+  ln -s /data/uploads /app/assets/upload
+  ln -s /data/storage /app/storage
+  chown -R www-data:www-data /data/uploads /data/storage
+fi
+mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs
+chown -R www-data:www-data /app/storage/ /app/bootstrap/cache
+printf '%s\n' "$PREVIEW_PASSWORD" | htpasswd -ciB /etc/apache2/linksoft.htpasswd preview >/dev/null
+chmod 640 /etc/apache2/linksoft.htpasswd
+chgrp www-data /etc/apache2/linksoft.htpasswd
+sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf
+exec apache2-foreground
````

### 04 — إصلاح بناء إضافات PHP

- التاريخ: 2026-11-28T20:16:50Z
- المنفذ: Railway Agent
- الفرع: `railway-deployment`
- الالتزام: [a62837d](https://github.com/7eaur/linksoft/commit/a62837d6a0879f5c64b48d0ea72ced415015e1d6)؛ الأب: `ad3d6854febe5f5c1e68cab5fdf057027f113901`
- شرح الأسطر: Dockerfile السطر 2: حذف إعادة تجميع curl/xml/simplexml/xmlreader/xmlwriter/dom الموجودة مسبقًا في الصورة؛ الإبقاء على ftp وبقية الإضافات اللازمة. السبب خطأ ext/dom/dom_ce.h أثناء تجميع xmlreader.
- نتيجة الاختبار/الحالة: نجح البناء وفحص Composer وفق تقرير الوكيل، ثم تعطل التشغيل بسبب تعارض Apache MPM.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `Dockerfile`

الحالة: modified؛ إضافة 1، حذف 1. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -1,5 +1,5 @@
 FROM php:8.2-apache
-RUN apt-get update && apt-get install -y --no-install-recommends libfreetype6-dev libjpeg62-turbo-dev libpng-dev libzip-dev libonig-dev libxml2-dev libcurl4-openssl-dev libicu-dev default-mysql-client apache2-utils ca-certificates unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j2 pdo_mysql gd zip mbstring bcmath intl curl xml simplexml xmlreader xmlwriter dom soap ftp exif pcntl && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
+RUN apt-get update && apt-get install -y --no-install-recommends libfreetype6-dev libjpeg62-turbo-dev libpng-dev libzip-dev libonig-dev libxml2-dev libcurl4-openssl-dev libicu-dev default-mysql-client apache2-utils ca-certificates unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j2 pdo_mysql gd zip mbstring bcmath intl soap ftp exif pcntl && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
 COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
 WORKDIR /app
 COPY project/project/ /app/
````

### 05 — إصلاح تعارض Apache MPM

- التاريخ: 2026-11-28T20:23:21Z
- المنفذ: Railway Agent
- الفرع: `railway-deployment`
- الالتزام: [e0e3254](https://github.com/7eaur/linksoft/commit/e0e3254a0217d098ab412c339ee89b971b5b172c)؛ الأب: `a62837d6a0879f5c64b48d0ea72ced415015e1d6`
- شرح الأسطر: railway/start.sh الأسطر المضافة 39–43: حذف روابط تفعيل mpm_event وmpm_worker، تفعيل mpm_prefork عند غيابه، تسجيل الوحدات ومسارات تعريفها، تنفيذ apache2ctl -t قبل بدء الخادم. لم يغير قاعدة البيانات أو التصميم.
- نتيجة الاختبار/الحالة: نجاح deployment b643d4ed-4c37-467b-8fab-02308aaf9b2f، Syntax OK وhealthz 200؛ المعاينة محمية آنذاك ولم يُختبر الدخول.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `railway/start.sh`

الحالة: modified؛ إضافة 5، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -36,4 +36,9 @@ printf '%s\n' "$PREVIEW_PASSWORD" | htpasswd -ciB /etc/apache2/linksoft.htpasswd
 chmod 640 /etc/apache2/linksoft.htpasswd
 chgrp www-data /etc/apache2/linksoft.htpasswd
 sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf
+rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
+[ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod mpm_prefork >/dev/null
+echo "Apache MPMs enabled: $(ls /etc/apache2/mods-enabled | grep '^mpm_.*load' | tr '\n' ' ')"
+grep -rIl 'LoadModule mpm_' /etc/apache2 2>/dev/null | tr '\n' ' '; echo
+apache2ctl -t
 exec apache2-foreground
````

### 06 — إلغاء كلمة مرور المعاينة وحماية تنزيل قاعدة البيانات

- التاريخ: 2026-11-28T20:28:45Z
- المنفذ: ChatGPT
- الفرع: `railway-deployment`
- الالتزام: [d375d87](https://github.com/7eaur/linksoft/commit/d375d8707c6aa8ace2f8e210c2f5eff62db0443a)؛ الأب: `e0e3254a0217d098ab412c339ee89b971b5b172c`
- شرح الأسطر: routes/web.php: استبدال مسار تصدير SQL الذي ينفذ mysqldump ويعيد ملفًا بمسار abort(404) دفاعًا على مستوى التطبيق. apache.conf: حذف AuthType/AuthName/AuthUserFile/Require valid-user ووضع Require all granted؛ بقاء قواعد حجب الملفات والمسار الحساس. start.sh: إزالة اشتراط PREVIEW_PASSWORD وأوامر إنشاء htpasswd وتعديل ملكيته. مصادقة Laravel العادية لم تتغير.
- نتيجة الاختبار/الحالة: نجح النشر وGET / أعاد 200؛ ظهرت مشكلة تنسيق بسبب HTTP للأصول. لم تُحذف قيمة المتغير القديم من Railway في هذا الالتزام.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `project/project/routes/web.php`

الحالة: modified؛ إضافة 2، حذف 14. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -37,21 +37,9 @@
 |
 */
 
+// Database backups are managed privately on the hosting platform.
 Route::get('/download-database', function () {
-    $databaseName = env('DB_DATABASE');
-    $username = env('DB_USERNAME');
-    $password = env('DB_PASSWORD');
-
-    // Path to save the dump
-    $fileName = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
-    $filePath = storage_path('app/' . $fileName);
-
-    // Run mysqldump command
-    $command = "mysqldump -u{$username} -p{$password} {$databaseName} > {$filePath}";
-    system($command);
-
-    // Return file as download
-    return response()->download($filePath)->deleteFileAfterSend(true);
+    abort(404);
 });
 
 
````

#### `railway/apache.conf`

الحالة: modified؛ إضافة 1، حذف 4. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -4,10 +4,7 @@
     <Directory /var/www/linksoft-public>
         Options -Indexes +FollowSymLinks
         AllowOverride None
-        AuthType Basic
-        AuthName "Linksoft private test"
-        AuthUserFile /etc/apache2/linksoft.htpasswd
-        Require valid-user
+        Require all granted
         RewriteEngine On
         RewriteRule "(^|/)\." - [F,L]
         RewriteRule "^download-database(?:/|$)" - [F,L,NC]
````

#### `railway/start.sh`

الحالة: modified؛ إضافة 1، حذف 4. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -1,7 +1,7 @@
 #!/bin/sh
 set -eu
 cd /app
-: "${DB_HOST:?}" "${DB_DATABASE:?}" "${DB_USERNAME:?}" "${DB_PASSWORD:?}" "${APP_KEY:?}" "${PREVIEW_PASSWORD:?}" "${INITIAL_ADMIN_PASSWORD:?}"
+: "${DB_HOST:?}" "${DB_DATABASE:?}" "${DB_USERNAME:?}" "${DB_PASSWORD:?}" "${APP_KEY:?}" "${INITIAL_ADMIN_PASSWORD:?}"
 export MYSQL_PWD="$DB_PASSWORD"
 mysql_cmd() { mysql --protocol=TCP -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" "$DB_DATABASE" "$@"; }
 i=0
@@ -32,9 +32,6 @@ if [ -d /data ]; then
 fi
 mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs
 chown -R www-data:www-data /app/storage/ /app/bootstrap/cache
-printf '%s\n' "$PREVIEW_PASSWORD" | htpasswd -ciB /etc/apache2/linksoft.htpasswd preview >/dev/null
-chmod 640 /etc/apache2/linksoft.htpasswd
-chgrp www-data /etc/apache2/linksoft.htpasswd
 sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf
 rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
 [ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod mpm_prefork >/dev/null
````

### 07 — إصلاح الروابط غير الآمنة للملفات والتصميم

- التاريخ: 2026-11-28T20:31:28Z
- المنفذ: Railway Agent
- الفرع: `railway-deployment`
- الالتزام: [3b51b50](https://github.com/7eaur/linksoft/commit/3b51b50390aa4bbfa81173f8580ea7f0b2c9fdc5)؛ الأب: `d375d8707c6aa8ace2f8e210c2f5eff62db0443a`
- شرح الأسطر: TrustProxies.php السطر 15 تقريبًا (رقم دقيق في فرق Git): استبدال protected $proxies; بقيمة '*' لقبول ترويسات بروكسي Railway والتعرف على HTTPS عند توليد روابط الأصول. القرار مبني على مرور التطبيق عبر الحافة؛ يجب مراجعة حدود الثقة قبل توسيع وصول الشبكة.
- نتيجة الاختبار/الحالة: نجاح النشر 3992bdce-d369-4782-9f9b-740b6a1846a5. وفق الوكيل 34 أصلًا على الرئيسية و11 في صفحة الإدارة أعادت 200 وMIME صحيح؛ صفر روابط HTTP في الصفحتين. لم يُثبت فحص بصري كامل أو تسجيل دخول.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `project/project/app/Http/Middleware/TrustProxies.php`

الحالة: modified؛ إضافة 1، حذف 1. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -12,7 +12,7 @@ class TrustProxies extends Middleware
      *
      * @var array<int, string>|string|null
      */
-    protected $proxies;
+    protected $proxies = "*"; // Railway edge terminates TLS; app is only reachable through it
 
     /**
      * The headers that should be used to detect proxies.
````

### 08 — إعداد خطة التعريب والتحليل اللاحق

- التاريخ: 2026-11-28T20:40:51Z
- المنفذ: ChatGPT
- الفرع: `work/ar-localization`
- الالتزام: [8b6216c](https://github.com/7eaur/linksoft/commit/8b6216c49816e624ef13283df1106384ae15d245)؛ الأب: `3b51b50390aa4bbfa81173f8580ea7f0b2c9fdc5`
- شرح الأسطر: إضافة docs/README.md (9 أسطر) لتحديد ترتيب العمل، docs/01-localization-task.md (26 سطرًا) لنطاق التعريب الثنائي وRTL/LTR والاختبارات والقبول، docs/02-architecture-plan.md (18 سطرًا) لخطة توثيق المعمارية والملفات بعد قبول التعريب. لا تعديل وظيفي في هذا الالتزام.
- نتيجة الاختبار/الحالة: فرع العمل مستقل؛ لم يُنشر التعريب ولم يُنجز بهذه الإضافة.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `docs/01-localization-task.md`

الحالة: added؛ إضافة 26، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,26 @@
+# مهمة Work: التعريب الشامل ودعم اللغتين
+
+## الهدف
+تحويل التطبيق الأصلي Gamers Arena إلى متجر عربي افتراضي يدعم الإنجليزية كاملة، مع RTL/LTR حقيقيين، دون إعادة تصميم أو تغيير منطق الأعمال. المستودع 7eaur/linksoft، فرع العمل work/ar-localization، جذر التطبيق project/project، قاعدة البيانات MySQL. لا تعدل main أو railway-deployment مباشرة. راجع آخر إصلاحات النشر قبل البدء وادمج أي إصلاحات لازمة دون إلغاء الحماية.
+
+## 1. الاستكشاف والتخطيط قبل التعديل
+- افحص آلية Laravel localization، ملفات lang وresources/lang إن وجدت، JSON وPHP، helpers، middleware اللغة، نموذج Language وجداول المحتوى وبيانات الإعدادات. لا تفترض مواقع الملفات. افحص قوالب Blade للوضع الداكن والفاتح، واجهة الإدارة والعميل وواجهات المصادقة، JS وقواعد CSS وخطوط وأصول المشروع. افحص مسارات API ورسائلها القابلة للعرض مع إبقاء عقود API ثابتة.
+- سجل جرد الشاشات والمفاتيح والنصوص الصلبة والمحتوى المخزن وقوالب الإشعارات، وما يدعم RTL بالفعل، وحدد خطة التنفيذ حسب الأولوية. لا تترجم vendor أو المكتبات الخارجية أو المعرفات التقنية أو مفاتيح JSON أو أسماء المسارات أو الحقول.
+- أنشئ docs/localization/inventory.md وglossary.md وprogress.md وسجل الاختبارات أثناء العمل.
+
+## 2. تنفيذ التعريب
+- ترجمة بشرية المعنى إلى العربية الفصحى السهلة لمتجر شحن ألعاب وبطاقات وخدمات رقمية. مصطلحات موحدة: شحن الألعاب، معرّف اللاعب، بطاقات رقمية، المحفظة، الرصيد، الطلبات، استرداد المبلغ، تذاكر الدعم. احتفظ بالأسماء التجارية ومعرّفات المستخدمين والرموز المالية وأكواد القسائم كما هي.
+- غطِّ جميع النصوص المرئية في واجهات المتجر والعميل والإدارة: الرئيسية، الأقسام والبحث والمنتجات وتفاصيلها، التسجيل والدخول واستعادة كلمة المرور، السلة/الشراء والدفع حسب الموجود، المحفظة والمعاملات، إدارة الطلبات والمنتجات والمزودين والمستخدمين والتقارير والإعدادات والصلاحيات والدعم، أخطاء التحقق ورسائل النظام والإشعارات وقوالب البريد، الصفحات القانونية والمدونة والبيانات الوصفية SEO الموجودة. لا تخترع وظائف غير موجودة؛ صنفها غير منطبقة. استخرج النصوص الصلبة إلى نظام الترجمة المعتمد، وحافظ على placeholders وpluralization والترميز.
+- دعم المحتوى الديناميكي المخزن في قاعدة البيانات لكل لغة باستخدام البنية الحالية أولاً؛ لا تستبدل المحتوى الإنجليزي أو تمسح بيانات العملاء. استخدم migrations/seeders تكرارية آمنة عند الحاجة، مع نسخة احتياطية قبل أي تغيير بيانات، ولا تشغّلها على production قبل الموافقة. لا تترجم بيانات المستخدمين أو الأكواد أو أسماء العلامات تلقائياً. افصل المحتوى الذي يتطلب مراجعة بشرية.
+- العربية الافتراضية للزائر الجديد، الإنجليزية متاحة، حفظ الاختيار عبر الجلسة/تفضيل المستخدم وفق المعمارية، fallback واضح. اضبط lang/dir ديناميكياً لكل layout بما فيها الإدارة والعميل والوضعين. لا تغير أسماء مسارات أو مفاتيح API أو منطق المعاملات أو الترخيص.
+- RTL فعلي: CSS logical properties أو طبقة RTL متوافقة، القوائم الجانبية، الشبكات، النوافذ، التنقل، الجداول، الرسوم، حقول النماذج، القوائم المنسدلة، carousel، الأسهم الاتجاهية، التلميحات، النصوص الطويلة، الموبايل. لا تعكس الشعارات أو الأيقونات غير الاتجاهية. أبقِ أرقام الهاتف والإيميل والمعرّفات والأكواد في اتجاه مناسب. استخدم خطاً عربياً مرخصاً مناسباً دون تعطيل الإنجليزية أو أداء التحميل. حافظ على التصميم الأصلي.
+- لا تغير إعدادات الدفع أو المزودين أو التسجيل المعطلة لأغراض المعاينة، ولا تُرسل معاملات أو رسائل حقيقية. لا تضع أسرار في GitHub أو السجلات. احتفظ بمنع تنزيل قاعدة البيانات وحماية الملفات الحساسة وإصلاح HTTPS.
+
+## 3. الاختبار ومعايير القبول
+- تحقق من تطابق مفاتيح ar/en وعدم فقد placeholders أو نصوص إنجليزية غير مقصودة في العربية. أدرج قائمة الاستثناءات المبررة (علامات تجارية، بيانات المستخدم، إلخ).
+- اختبر العربية والإنجليزية في كل شاشة موجودة، سطح المكتب والهاتف، الداكن والفاتح، قبل/بعد تغيير اللغة، روابط CSS/JS والصور، و404/validation. استخدم متصفحاً ولقطات فعلية حيث تتاح البيئة. تحقق من عدم وجود قص أو تداخل أو تمرير أفقي غير مقصود ومن سلامة التنقل والنماذج. اختبر وظائف العميل والإدارة ببيانات تجريبية وعزل المعاملات الخارجية.
+- نفذ الاختبارات المناسبة وPHP lint وroute/view checks في بيئة اختبار، وسجل أوامر الاختبار والنتائج والقيود. لا تدّعِ اختباراً لم ينفذ. لا تنشر الفرع على production تلقائياً؛ جهز تقرير قبول وPR للمراجعة ثم اطلب الموافقة على النشر.
+- سلّم كوداً كاملاً منظماً على فرع العمل، مع التزام مرحلي واضح، وتقرير docs/localization/report.md يتضمن الملفات المعدلة، المفاتيح والتغطية، نتائج الاختبارات، لقطات أو روابط معاينة عند توفرها، المتبقي والمخاطر وخطة rollback. لا تعتبر المهمة مكتملة إذا بقيت أجزاء غير معربة أو RTL غير مختبر.
+
+## 4. المرحلة التالية
+لا تبدأ التحليل الشامل لكل الملفات قبل قبول التعريب. بعد القبول اتبع docs/02-architecture-plan.md.
````

#### `docs/02-architecture-plan.md`

الحالة: added؛ إضافة 18، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,18 @@
+# المرحلة الثانية: التحليل الهندسي الشامل (بعد التعريب)
+
+الحالة: مخطط فقط، لا يمثل نتائج تحليل فعلي. بعد قبول التعريب، افحص النسخة النهائية من الكود ودوّن الأدلة بالمسارات وأسماء الكلاسات والدوال والمسارات HTTP والجداول، دون نسخ الأسرار أو بيانات المستخدمين.
+
+## هيكل التوثيق المطلوب
+- architecture/overview.md: المعمارية والتقنيات والاعتماديات وحدود الوحدات وتدفق الطلب.
+- architecture/directory-map.md: خريطة المجلدات والملفات المملوكة للمشروع؛ وثّق كل ملف مصدر ودوره وعلاقاته، وجمّع vendor والأصول المولدة والصور حسب النوع والحزمة بدلاً من توثيق عشرات آلاف الملفات الخارجية سطراً بسطر.
+- architecture/file-index.md: فهرس ملف/دوره/الكلاسات والدوال الرئيسية/ما يستدعيه/ما يعتمد عليه/أين نعدل/المخاطر. قسّم الفهرس حسب الوحدة إن كبر.
+- architecture/routes-and-middleware.md: HTTP/API، المصادقة والصلاحيات والتحقق والـ middleware.
+- architecture/database.md: مخطط الجداول والحقول والعلاقات والفهارس والموديلات والترحيلات؛ ERD مبني على البنية الفعلية، لا بيانات شخصية.
+- modules/: ملفات منفصلة حسب الوحدات الموجودة بالفعل: المتجر، المنتجات، الشحن المباشر، البطاقات، الطلبات، الدفع، الرصيد، المستخدمون، الإدارة، الدعم، الترجمة، التكاملات والمهام المجدولة. وثّق مسار كل عملية من الواجهة إلى قاعدة البيانات، نقطة التعديل والاختبار.
+- frontend/: قوالب Blade، CSS/JS، الأصول والهوية، الوضعان الفاتح والداكن، دعم RTL/LTR، أماكن تعديل الصفحات.
+- operations/: Docker/Railway، متغيرات البيئة (أسماء فقط)، التخزين، النسخ الاحتياطي والاستعادة، jobs/cron، النشر والتراجع، ملاحظات الأمان والأداء.
+- change-guide.md: دليل عملي أين نعدل عند إضافة خدمة أو مزود أو تغيير صفحة أو سياسة أو ترجمة، مع مسارات دقيقة وخطوات تحقق.
+- audit/: قائمة المشكلات التقنية والملفات المكررة والديون والمخاطر حسب الأثر مع أدلة، دون حذف أو إعادة هيكلة أو تغيير السلوك أثناء مرحلة التوثيق.
+
+## منهجية العمل
+ابدأ بخريطة الملفات وتصنيف الكود المملوك مقابل الاعتماديات والأصول. ثم تتبع الوحدات والعمليات الفعلية، واربط الوثائق بالملفات والدوال والجداول. افصل بين الملاحظة المؤكدة والاستنتاج وما يحتاج تحقق. اختم بمصفوفة تغطية ونسخة commit الموثقة وأولوية التطوير. لا تُجر تغييرات وظيفية قبل موافقة المستخدم.
````

#### `docs/README.md`

الحالة: added؛ إضافة 9، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -0,0 +1,9 @@
+# توثيق مشروع Linksoft (Gamers Arena)
+
+هذا المجلد نقطة البداية للتوثيق الهندسي. لم يُنجز بعد تحليل الملفات أو التعريب. المصدر Laravel 10 في project/project، وملف قاعدة البيانات الأصلية project/SQL/install.sql. فرع النشر railway-deployment؛ فرع التعريب work/ar-localization.
+
+## ترتيب العمل
+1. تنفيذ مهمة التعريب الواردة في [01-localization-task.md](01-localization-task.md) واختبارها.
+2. بعد قبول التعريب، بدء [02-architecture-plan.md](02-architecture-plan.md) وتوثيق المشروع الفعلي.
+
+لا تُسجل أسرار أو مفاتيح أو بيانات مستخدمين في التوثيق. لا تخلط الحقائق المستخرجة من الكود مع الافتراضات. حدّث حالة الإنجاز بالأدلة والاختبارات.
````

### 09 — إصلاح فتح رابط admin/login مباشرة (405)

- التاريخ: 2026-11-28T20:51:10Z
- المنفذ: ChatGPT
- الفرع: `railway-deployment`
- الالتزام: [9fd5ee2](https://github.com/7eaur/linksoft/commit/9fd5ee24a719e2a190285ac5b9b6a3d1ac2fcdaa)؛ الأب: `3b51b50390aa4bbfa81173f8580ea7f0b2c9fdc5`
- شرح الأسطر: routes/admin.php: إضافة GET login يعيد التوجيه إلى admin.login مع إبقاء POST login ومسار المصادقة دون تغيير. الفرق يحدد الأسطر الدقيقة.
- نتيجة الاختبار/الحالة: رفع الالتزام ونجح النشر بحسب سجل لاحق. أبلغ المستخدم عن 419 بعد إرسال نموذج الدخول؛ لا يُعد تسجيل الدخول مختبرًا بنجاح.
- التراجع: عكس هذا الالتزام على فرعه بعد تقييم أثر الالتزامات اللاحقة؛ لا إعادة استيراد قاعدة البيانات.

#### `project/project/routes/admin.php`

الحالة: modified؛ إضافة 4، حذف 0. `@@` يحدد موضع الأسطر قبل وبعد. `+` إضافة و`-` حذف والأسطر الأخرى سياق.

````diff
@@ -85,6 +85,10 @@
 
     /*== Authentication Routes ==*/
     Route::get('/', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest:admin');
+    // Accept bookmarked and directly opened admin login URLs without changing the POST endpoint.
+    Route::get('login', function () {
+        return redirect()->route('admin.login');
+    })->name('login.redirect');
     Route::post('login', [LoginController::class, 'login'])->name('login.submit');
     Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request')
         ->middleware('guest:admin');
````

## سجل العمليات خارج Git (Railway، تسلسل زمني)

| رقم | التاريخ UTC | المنفذ | الإجراء والسبب | النتيجة والقيود |
|---|---|---|---|---|
| R01 | 2026-11-28 19:50 تقريبًا | ChatGPT | إنشاء مشروع linksoft في الحساب المتصل «متجر» ومساحة سامي؛ environment production | project 2f3b4d0f-9d7d-4d1c-8146-dc146b02c681؛ لم تُعدل مشاريع أخرى |
| R02 | 19:50 | ChatGPT | إنشاء MySQL من قالب Railway، volume 500MB على /var/lib/mysql | SUCCESS؛ استيراد 59 جدولًا في بدء تشغيل التطبيق؛ لا استيراد متكرر فوق قاعدة غير فارغة |
| R03 | 19:51–19:52 | ChatGPT | إنشاء linksoft-web وربطه بفرع railway-deployment، منفذ 8080، healthcheck /healthz ومهلة 240 ثانية، volume 500MB على /data، نطاق linksoft-web-production.up.railway.app | أول build فشل في xmlreader؛ لاحقًا نجح بعد إصلاحات الوكيل |
| R04 | 19:52 تقريبًا | ChatGPT | إعداد APP_NAME/APP_ENV/APP_DEBUG/APP_KEY/APP_URL/PORT وDB_* بمراجع MySQL وCACHE_DRIVER=file وSESSION_DRIVER=file وSESSION_SECURE_COOKIE=true وQUEUE_CONNECTION=database وFILESYSTEM_DRIVER/DISK=local وMAIL_MAILER=log وBROADCAST_DRIVER=log وLOG_CHANNEL=stderr وPREVIEW_PASSWORD وINITIAL_ADMIN_PASSWORD | لا تسجل القيم السرية؛ لا worker/scheduler مستقل؛ التحقق الحالي من قيم المتغيرات مقيد بصلاحيات OAuth |
| R05 | 20:00 تقريبًا | المستخدم ثم Railway Agent | تفعيل Railway Agent Dashboard وبدء إصلاح Docker/Apache | اكتمل الإصلاح في a62837d وe0e3254؛ نجح healthz |
| R06 | 20:28–20:31 | ChatGPT ثم Railway Agent | إزالة مصادقة المعاينة وتصحيح HTTPS | واجهة عامة 200؛ نجاح تحميل CSS/JS وفق الاختبار الشبكي؛ لا اختبار بصري كامل أو دخول |
| R07 | 20:40 | ChatGPT | إنشاء فرع work/ar-localization وخطط docs | لم يبدأ التعريب ضمن هذا الالتزام؛ لا نشر إنتاجي |
| R08 | 20:48 تقريبًا | المستخدم ثم ChatGPT | تفعيل Database Agent Tools وفحص صحة MySQL دون تغيير البيانات | MySQL 8.4.13؛ 0 اتصالات فاشلة و0 أقفال و0 استعلامات بطيئة مسجلة؛ حجم 184.3/500MB؛ لا جدول نسخ احتياطي؛ فحص الأعداد جزئي وتقديري |
| R09 | 20:48–20:50 | Railway Agent | فحص اكتمال التثبيت قراءة فقط ومقارنة dump في DB اختبار محلية | لا صلاحية SQL مباشرة للوكيل؛ 59 جدولًا في dump، الكتالوج والعملات والمخزون فارغة أصلًا، لم يجد seed إضافيًا لها؛ /top-ups صفحة 404 بمظهر 200؛ مسارات صيانة عامة تحتاج حماية، لم تُستدعَ |
| R10 | 20:51–20:53 | ChatGPT ثم Railway Agent | إصلاح GET admin/login؛ المستخدم أبلغ 419 عند POST، تكليف الوكيل بفحص Cookie/CSRF والجلسات | إصلاح 405 مرفوع؛ 419 قيد التحقيق وقت كتابة السجل، لا تعطيل CSRF ولا تغيير كلمة مرور أو بيانات؛ لا يُعد الدخول ناجحًا حتى التحقق |

## النواقص المفتوحة وقت إعداد السجل

- إصلاح 419 واختبار دخول الإدارة والعملاء فعليًا، دون تعطيل الأمان. أضف التزام الوكيل وتقرير الاختبار عند ظهوره.
- تأمين مسارات الصيانة العامة، ومراجعة حماية الملفات ومفاتيح التكاملات، وتقييم مخاطر المستودع العام. لم تُنفذ هذه الإصلاحات بعد في السجل الحالي.
- استكمال فحص /top-ups وصفحات 404 وحالات HTTP الصحيحة. التحقق من الكتالوج والعملات وإعدادها بموافقة المستخدم، وعدم اختراع بيانات إنتاجية أو استبدال الأصل.
- نسخ احتياطية مجدولة، queue/scheduler آمنان، وتحقق الإعدادات الحية. قاعدة البيانات تعمل لكن لا يوجد ضمان اكتمال كل الوظائف.
- قبول التعريب أولًا قبل التحليل الهندسي الشامل. لا يوجد ادعاء بأن خطة التعريب تعني تنفيذه.

## قالب المدخل التالي

رقم / التاريخ UTC / المنفذ / المهمة / الفرع / commit والأب / ملفات وأسطر قبل وبعد / فرق Git / السبب / أثر الوظائف والبيانات والأمان / الاختبار (أمر ونتيجة ودليل) / النشر / المخاطر والتراجع / الحالة.

## 10 — إصلاح أولي لخطأ 419 (الجلسة وCookie)

- التاريخ: 2026-11-28T21:01:00Z؛ المنفذ Railway Agent؛ الفرع railway-deployment.
- الالتزام: [e20c272](https://github.com/7eaur/linksoft/commit/e20c272d1927407fe0a3819de9d95d5a5e8bd713)؛ الأب: 9fd5ee24a719e2a190285ac5b9b6a3d1ac2fcdaa.
- الملف: `project/project/config/test.php`، السطر 1 قبل التعديل: سطر فارغ خارج PHP. حذفه لمنع إخراج محتوى قبل ترويسات الاستجابة، الأمر الذي منع إرسال Set-Cookie وفق تشخيص الوكيل (GET /admin لم يرسل Set-Cookie). لم يتغير أي نص ترجمة أو حماية CSRF أو بيانات.

```diff
@@ -1,4 +1,3 @@
-
 <?php
 return [
     "Home",
```

- نتيجة النشر: e5e81a96-6173-4281-86a3-6ef1ff3d979a، SUCCESS حسب Railway. تحقق تسجيل الدخول الفعلي لا يزال قيد الاختبار؛ لا تعتبر 419 محلولة نهائيًا بعد.
- التراجع: عكس الالتزام بعد مراجعة أثر إعادة السطر الفارغ؛ يوصى بعدم إعادته لأنه يفسد ترويسات HTTP.

## R11 — فحص تكامل العرض والمسارات والبيانات (2026-11-28 21:01 UTC وما بعده)

- بلاغ المستخدم: قائمة Top Up تعرض (4) لكل قسم بينما صفحة العرض تعرض No data found.
- دليل الكود: helpers.php 836–865 يقرأ الأقسام من Cache cat_data ويوجهها إلى top-up أو cards مع category؛ 975–979 يطبع active_children المخزن. UpdateChildCountJob.php ينفذ ShouldQueue ويحسب العناصر الفعالة ذات الخدمات الفعالة؛ عامل queue مستقل لم يجهز في النشر الأول. topupList في TopUpController لا يشترط activeServices بخلاف getDirectTopUp، وCardController يشترطه في العرض وJSON. هذه فجوة اتساق مؤكدة في الكود، لكن سبب الرقم 4 الحي يحتاج فحص سجلات/JSON. لا تفترض أن الجداول الحية فارغة اعتمادًا على dump فقط.
- المهمة e70de8a5-94b3-474f-be7d-6242519e8152 أُرسلت إلى الوكيل بعد مهمة الجلسات؛ الحالة عند الإرسال pending. نطاقها فحص تكامل GET/POST/AJAX/API/DB وعرض وأمان وصلاحيات وحالات HTTP، مع اختبارات مالية محلية معزولة فقط وعدم تغيير بيانات حية أو فرع التعريب. لا إصلاحات كتالوج جديدة موثقة حتى الآن. أضف النتائج والفروق الحقيقية عند الإنجاز.

## R12 — نتائج التحقق من إصلاح 419

تقرير الوكيل النهائي: GET /admin يعيد XSRF-TOKEN وlinksoft_session مع Secure وSameSite=Lax، والجلسة HttpOnly؛ POST بكلمة خاطئة أعاد 302 ووصل للتحقق من الاعتماد، وPOST دون رمز أعاد 419. دخول إدارة صحيح في قاعدة محلية مؤقتة أعاد 302 إلى dashboard ثم 200. دخول عميل خاطئ عبر الموقع أعاد 302 دون 419. لم يُختبر دخول صحيح بحساب الإدارة أو العميل الحي. لا بيانات أو مفاتيح تغيرت.

## 11 — Purge vendor demo cache/sessions/logs shipped in storage (stale 'cat_data' showed categories that do not exist)

- المنفذ Railway Agent؛ التاريخ 2026-11-28T21:05:50Z؛ الفرع railway-deployment؛ [الالتزام 6d094a6](https://github.com/7eaur/linksoft/commit/6d094a62c714a002fe8b94929a0cf1b76368617e)؛ الأب e20c272d1927407fe0a3819de9d95d5a5e8bd713.
- السبب والأثر: حذف Cache التجريبي المرفق والجلسات والسجلات من صورة Docker وتنظيفها مرة واحدة داخل /data؛ يزيل فئات وهمية غير موجودة في البيانات المرئية. لا تعديل لجداول DB.
- نتيجة الاختبار: تقرير الوكيل 8 اختبارات Feature و17 assertion على MySQL محلي مؤقت؛ لم يثبت فشل الاختبارات قبل الإصلاح. النشر 82ece133-b0e3-4faf-8822-4b779f9ec32f SUCCESS، القوائم الحية JSON فارغة و/ top-ups (بدون المسافة) و/cards يعيدان 200؛ لا دخول حقيقي أو اختبار بصري كامل. التراجع بعكس الالتزام بعد اختبار تبعياته دون إعادة استيراد البيانات.

### `Dockerfile`

modified، +1 / -1. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -6,7 +6,7 @@ COPY project/project/ /app/
 COPY project/SQL/install.sql /opt/linksoft/install.sql
 COPY railway/apache.conf /etc/apache2/sites-available/000-default.conf
 COPY railway/start.sh /usr/local/bin/linksoft-start
-RUN chmod +x /usr/local/bin/linksoft-start && rm -f /app/.env /app/firebase-service.json /app/main-cedar-391910-cd7c5ebfdd8b.json /app/assets/main-cedar-391910-cd7c5ebfdd8b.json /app/bootstrap/cache/config.php /app/bootstrap/cache/routes*.php && mkdir -p /app/storage/framework/{cache,sessions,views} /app/storage/logs /app/bootstrap/cache /var/www/linksoft-public && mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views && cp -a /app/assets/upload /opt/linksoft/upload-seed && ln -s /app/assets /var/www/linksoft-public/assets && ln -s /app/firebase-messaging-sw.js /var/www/linksoft-public/firebase-messaging-sw.js && printf '%s\n' '<?php require "/app/index.php";' > /var/www/linksoft-public/index.php && printf 'ok\n' > /var/www/linksoft-public/healthz && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/assets/upload && composer check-platform-reqs --no-dev
+RUN chmod +x /usr/local/bin/linksoft-start && rm -rf /app/storage/framework/cache/data /app/storage/framework/cache/facade-*.php /app/storage/framework/cache/laravel-excel /app/storage/framework/sessions/* /app/storage/framework/views/*.php /app/storage/logs/* /app/storage/main-cedar-391910-cd7c5ebfdd8b.json && rm -f /app/.env /app/firebase-service.json /app/main-cedar-391910-cd7c5ebfdd8b.json /app/assets/main-cedar-391910-cd7c5ebfdd8b.json /app/bootstrap/cache/config.php /app/bootstrap/cache/routes*.php && mkdir -p /app/storage/framework/{cache,sessions,views} /app/storage/logs /app/bootstrap/cache /var/www/linksoft-public && mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views && cp -a /app/assets/upload /opt/linksoft/upload-seed && ln -s /app/assets /var/www/linksoft-public/assets && ln -s /app/firebase-messaging-sw.js /var/www/linksoft-public/firebase-messaging-sw.js && printf '%s\n' '<?php require "/app/index.php";' > /var/www/linksoft-public/index.php && printf 'ok\n' > /var/www/linksoft-public/healthz && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/assets/upload && composer check-platform-reqs --no-dev
 ENV PORT=8080
 EXPOSE 8080
 CMD ["/usr/local/bin/linksoft-start"]
```

### `railway/start.sh`

modified، +6 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -25,6 +25,12 @@ if [ -d /data ]; then
     cp -an /app/storage/. /data/storage/
     touch /data/.seeded
   fi
+  if [ ! -e /data/.demo-cache-purged ]; then
+    # Earlier seeding copied the vendor's demo cache/sessions (stale categories, "Live Streaming (4)" etc.) into the volume.
+    rm -rf /data/storage/framework/cache/data /data/storage/framework/cache/facade-*.php /data/storage/framework/cache/laravel-excel /data/storage/framework/views/*.php /data/storage/logs/laravel-2025-*.log /data/storage/main-cedar-391910-cd7c5ebfdd8b.json
+    rm -f /data/storage/framework/sessions/6DjncjDLNEPx7ocpUIMONIqpWCSvMF3YZbYPAnoJ /data/storage/framework/sessions/PwLIGEWZqs00ZvA3rHJSKXRu1DSbRnNy0D7sqdbL /data/storage/framework/sessions/Qe0FXQ4nHYhCL0wlkvVuRyg64FCGOD1biaLlGPmx
+    touch /data/.demo-cache-purged
+  fi
   rm -rf /app/assets/upload /app/storage
   ln -s /data/uploads /app/assets/upload
   ln -s /data/storage /app/storage
```

## 12 — Menu, list pages and JSON show live visible-product counts; hide top-ups without active services; drop category cache on change

- المنفذ Railway Agent؛ التاريخ 2026-11-28T21:06:42Z؛ الفرع railway-deployment؛ [الالتزام 7774d51](https://github.com/7eaur/linksoft/commit/7774d51e6510a36f3db65ca3406e862c8668d003)؛ الأب 6d094a62c714a002fe8b94929a0cf1b76368617e.
- السبب والأثر: توحيد عد المنتجات المتاحة بين القائمة والعرض وJSON، واحتساب المنتجات النشطة ذات خدمة فعالة، وإبطال cache الأقسام عند تغييرها؛ إضافة اختبارات محلية.
- نتيجة الاختبار: تقرير الوكيل 8 اختبارات Feature و17 assertion على MySQL محلي مؤقت؛ لم يثبت فشل الاختبارات قبل الإصلاح. النشر 82ece133-b0e3-4faf-8822-4b779f9ec32f SUCCESS، القوائم الحية JSON فارغة و/ top-ups (بدون المسافة) و/cards يعيدان 200؛ لا دخول حقيقي أو اختبار بصري كامل. التراجع بعكس الالتزام بعد اختبار تبعياته دون إعادة استيراد البيانات.

### `project/project/.phpunit.result.cache`

modified، +1 / -1. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -1 +1 @@
-{"version":1,"defects":[],"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.279}}
\ No newline at end of file
+{"version":1,"defects":[],"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.279,"Tests\\Feature\\CategoryLiveCountTest::test_live_counts_override_stale_stored_counts":0.109,"Tests\\Feature\\CategoryLiveCountTest::test_card_json_and_pages_agree":0.557,"Tests\\Feature\\CategoryLiveCountTest::test_header_menu_shows_live_count":0.123,"Tests\\Feature\\CategoryLiveCountTest::test_category_cache_is_dropped_on_change":0.019}}
\ No newline at end of file
```

### `project/project/app/Helpers/helpers.php`

modified، +1 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -855,6 +855,7 @@ function getHeaderMenuData()
                         ->orderBy('sort_by', 'asc')->get();
                     \Cache::put('cat_data', $catData);
                 }
+                \App\Models\Category::withLiveCounts($catData);
                 $menuIDetails = [
                     'name' => $pageDetails->page_name ?? $pageDetails->name ?? $menuItem,
                     'route' => isset($pageDetails->slug) ? route('page', $pageDetails->slug) : ($pageDetails->custom_link ?? staticPagesAndRoutes($menuItem)),
```

### `project/project/app/Http/Controllers/Frontend/CardController.php`

modified، +4 / -4. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -28,8 +28,8 @@ public function __construct()
 
     public function cardList(Request $request)
     {
-        $data['categories'] = Category::type('card')->active()->sort()
-            ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']);
+        $data['categories'] = Category::withLiveCounts(Category::type('card')->active()->sort()
+            ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']));
 
         $data['cards'] = Card::select(['id', 'category_id', 'region', 'status',
             'name', 'slug', 'image', 'total_review', 'avg_rating', 'sell_count'])
@@ -62,8 +62,8 @@ public function getCard(Request $request)
         $limit = request()->get('limit', 6);
 
         if (!$request->catId) {
-            $data['categories'] = Category::type('card')->active()->sort()
-                ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']);
+            $data['categories'] = Category::withLiveCounts(Category::type('card')->active()->sort()
+                ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']));
         }
 
         $data['cards'] = Card::select(['id', 'category_id', 'region', 'status',
```

### `project/project/app/Http/Controllers/Frontend/TopUpController.php`

modified، +4 / -3. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -32,7 +32,7 @@ public function __construct()
 
     public function topupList(Request $request)
     {
-        $data['categories'] = Category::where('type', 'top_up')->where('status', 1)->get();
+        $data['categories'] = Category::withLiveCounts(Category::where('type', 'top_up')->where('status', 1)->get());
         list($min, $max) = array_pad(explode(';', $request->my_range, 2), 2, 0);
 
         $valueRange = TopUpService::selectRaw('MAX(price) as highValue, MIN(price) as lowValue')->first();
@@ -43,6 +43,7 @@ public function topupList(Request $request)
 
 
         $data['topUp'] = TopUp::where('status', 1)
+            ->whereHas('activeServices')
             ->when(isset($request->search) && !empty($request->search), function ($query) use ($request) {
                 $query->where('name', 'LIKE', "%{$request->search}%");
             })
@@ -72,10 +73,10 @@ public function getDirectTopUp(Request $request)
         $limit = request()->get('limit', 16);
 
         if (!$request->catId) {
-            $data['categories'] = Category::type('top_up')
+            $data['categories'] = Category::withLiveCounts(Category::type('top_up')
                 ->active()
                 ->sort()
-                ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']);
+                ->get(['id', 'name', 'icon', 'type', 'active_children', 'status', 'sort_by']));
         }
 
         $data['topUps'] = TopUp::select(['id', 'category_id', 'status', 'name', 'slug', 'image'])
```

### `project/project/app/Models/Category.php`

modified، +28 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -13,6 +13,34 @@ class Category extends Model
 
     protected $guarded = ['id'];
 
+    protected static function booted()
+    {
+        // The header menu caches the category list; drop it whenever categories change.
+        $forget = fn() => \Cache::forget('cat_data');
+        static::saved($forget);
+        static::deleted($forget);
+        static::restored($forget);
+    }
+
+    /**
+     * Overwrite the stored (queue-maintained, possibly stale) active_children
+     * with the number of products that are actually visible on the storefront:
+     * status = 1 and at least one active service.
+     */
+    public static function withLiveCounts($categories)
+    {
+        $counts = [
+            'card' => Card::where('status', 1)->whereHas('activeServices')
+                ->selectRaw('category_id, COUNT(*) as c')->groupBy('category_id')->pluck('c', 'category_id'),
+            'top_up' => TopUp::where('status', 1)->whereHas('activeServices')
+                ->selectRaw('category_id, COUNT(*) as c')->groupBy('category_id')->pluck('c', 'category_id'),
+        ];
+        foreach ($categories as $category) {
+            $category->active_children = (int)($counts[$category->type][$category->id] ?? 0);
+        }
+        return $categories;
+    }
+
     public function scopeActive($query)
     {
         return $query->where('status', 1);
```

### `project/project/tests/Feature/CategoryLiveCountTest.php`

added، +78 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -0,0 +1,78 @@
+<?php
+
+namespace Tests\Feature;
+
+use App\Models\Category;
+use Illuminate\Foundation\Testing\DatabaseTransactions;
+use Illuminate\Support\Facades\DB;
+use Tests\TestCase;
+
+/**
+ * Regression: categories.active_children is maintained by a queued job and can be
+ * stale (live menu showed "(4)" while every list page said "No data found").
+ * Menu, list pages and JSON must report the number of products actually visible.
+ * Rows are written with the query builder so model events (and the job) do not run.
+ */
+class CategoryLiveCountTest extends TestCase
+{
+    use DatabaseTransactions;
+
+    private function seedFixture(): array
+    {
+        $now = now();
+        $cat = fn($name, $type) => DB::table('categories')->insertGetId([
+            'name' => $name, 'type' => $type, 'icon' => 'fa-solid fa-gamepad', 'status' => 1,
+            'sort_by' => 1, 'active_children' => 4, 'created_at' => $now, 'updated_at' => $now,
+        ]);
+        $c1 = $cat('Fixture Card Cat', 'card');
+        $c2 = $cat('Fixture TopUp Cat', 'top_up');
+
+        $cardVisible = DB::table('cards')->insertGetId(['category_id' => $c1, 'name' => 'Vis Card', 'slug' => 'vis-card', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
+        DB::table('card_services')->insert(['card_id' => $cardVisible, 'name' => 'S', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
+        DB::table('cards')->insert(['category_id' => $c1, 'name' => 'NoSvc Card', 'slug' => 'nosvc-card', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
+
+        $tu = DB::table('top_ups')->insertGetId(['category_id' => $c2, 'name' => 'NoSvc TopUp', 'slug' => 'nosvc-topup', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
+
+        return [$c1, $c2];
+    }
+
+    public function test_live_counts_override_stale_stored_counts(): void
+    {
+        [$c1, $c2] = $this->seedFixture();
+        $cats = Category::withLiveCounts(Category::whereIn('id', [$c1, $c2])->orderBy('id')->get());
+        $this->assertSame(1, $cats[0]->active_children);
+        $this->assertSame(0, $cats[1]->active_children);
+    }
+
+    public function test_card_json_and_pages_agree(): void
+    {
+        [$c1, $c2] = $this->seedFixture();
+        $json = $this->getJson('/card/list/' . $c1);
+        $json->assertOk();
+        $this->assertCount(1, $json->json('cards'));
+
+        $all = $this->getJson('/card/list')->json('categories');
+        $byId = collect($all)->keyBy('id');
+        $this->assertSame(1, $byId[$c1]['active_children']);
+
+        $html = $this->get('/top-ups?category=' . $c2)->assertOk()->getContent();
+        $this->assertStringContainsString('No data found', $html);
+        $this->assertStringNotContainsString('NoSvc TopUp', $html);
+    }
+
+    public function test_header_menu_shows_live_count(): void
+    {
+        [$c1, $c2] = $this->seedFixture();
+        \Cache::forget('cat_data');
+        $html = $this->get('/')->assertOk()->getContent();
+        $this->assertMatchesRegularExpression('/Fixture TopUp Cat<span>\(0\)<\/span>/', $html);
+        $this->assertDoesNotMatchRegularExpression('/Fixture TopUp Cat<span>\(4\)<\/span>/', $html);
+    }
+
+    public function test_category_cache_is_dropped_on_change(): void
+    {
+        \Cache::put('cat_data', 'stale');
+        Category::create(['name' => 'Cache Probe', 'type' => 'card', 'icon' => 'x', 'status' => 1, 'sort_by' => 1]);
+        $this->assertNull(\Cache::get('cat_data'));
+    }
+}
```

## 13 — Return 404 instead of 500 for blog-details without slug and unknown gateway in supported-currency

- المنفذ Railway Agent؛ التاريخ 2026-11-28T21:07:11Z؛ الفرع railway-deployment؛ [الالتزام 67e8c25](https://github.com/7eaur/linksoft/commit/67e8c251f990836a8dd4b44a0a43a0e867e5f83e)؛ الأب 7774d51e6510a36f3db65ca3406e862c8668d003.
- السبب والأثر: تصحيح استجابة المسارات العامة عند عدم وجود المقال أو بوابة الدفع؛ إضافة اختبارات لحالات الخطأ.
- نتيجة الاختبار: تقرير الوكيل 8 اختبارات Feature و17 assertion على MySQL محلي مؤقت؛ لم يثبت فشل الاختبارات قبل الإصلاح. النشر 82ece133-b0e3-4faf-8822-4b779f9ec32f SUCCESS، القوائم الحية JSON فارغة و/ top-ups (بدون المسافة) و/cards يعيدان 200؛ لا دخول حقيقي أو اختبار بصري كامل. التراجع بعكس الالتزام بعد اختبار تبعياته دون إعادة استيراد البيانات.

### `project/project/.phpunit.result.cache`

modified، +1 / -1. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -1 +1 @@
-{"version":1,"defects":[],"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.279,"Tests\\Feature\\CategoryLiveCountTest::test_live_counts_override_stale_stored_counts":0.109,"Tests\\Feature\\CategoryLiveCountTest::test_card_json_and_pages_agree":0.557,"Tests\\Feature\\CategoryLiveCountTest::test_header_menu_shows_live_count":0.123,"Tests\\Feature\\CategoryLiveCountTest::test_category_cache_is_dropped_on_change":0.019}}
\ No newline at end of file
+{"version":1,"defects":{"Tests\\Feature\\PublicEdgeStatusTest::test_post_without_csrf_is_419_and_admin_requires_login":7},"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.09,"Tests\\Feature\\CategoryLiveCountTest::test_live_counts_override_stale_stored_counts":0.017,"Tests\\Feature\\CategoryLiveCountTest::test_card_json_and_pages_agree":0.248,"Tests\\Feature\\CategoryLiveCountTest::test_header_menu_shows_live_count":0.099,"Tests\\Feature\\CategoryLiveCountTest::test_category_cache_is_dropped_on_change":0.006,"Tests\\Feature\\PublicEdgeStatusTest::test_blog_details_without_slug_is_404":0.032,"Tests\\Feature\\PublicEdgeStatusTest::test_supported_currency_unknown_gateway_is_404":0.014,"Tests\\Feature\\PublicEdgeStatusTest::test_post_without_csrf_is_419_and_admin_requires_login":0.272,"Tests\\Feature\\PublicEdgeStatusTest::test_admin_dashboard_requires_login":0.009}}
\ No newline at end of file
```

### `project/project/app/Http/Controllers/Frontend/BlogController.php`

modified، +2 / -1. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -48,8 +48,9 @@ public function blog(Request $request, $slug = null)
         return view(template() . 'blog', $data);
     }
 
-    public function blogDetails(Request $request, $slug)
+    public function blogDetails(Request $request, $slug = null)
     {
+        abort_if(!$slug, 404);
         $data['pageSeo']['page_title'] = 'Blog Details';
         $data['blogDetails'] = BlogDetails::with('blog')
             ->whereHas('blog', function ($query) use($slug) {
```

### `project/project/app/Http/Controllers/User/DepositController.php`

modified، +1 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -19,6 +19,7 @@ class DepositController extends Controller
     public function supportedCurrency(Request $request)
     {
         $gateway = Gateway::where('id', $request->gateway)->first();
+        abort_if(!$gateway, 404);
         return response([
             'success' => true,
             'data' => $gateway->supported_currency,
```

### `project/project/tests/Feature/PublicEdgeStatusTest.php`

added، +23 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -0,0 +1,23 @@
+<?php
+
+namespace Tests\Feature;
+
+use Tests\TestCase;
+
+class PublicEdgeStatusTest extends TestCase
+{
+    public function test_blog_details_without_slug_is_404(): void
+    {
+        $this->get('/blog-details')->assertNotFound();
+    }
+
+    public function test_supported_currency_unknown_gateway_is_404(): void
+    {
+        $this->get('/supported-currency?gateway=999999')->assertNotFound();
+    }
+
+    public function test_admin_dashboard_requires_login(): void
+    {
+        $this->get('/admin/dashboard')->assertRedirect('/admin');
+    }
+}
```

## 14 — Record change history; restore tracked phpunit cache file

- المنفذ Railway Agent؛ التاريخ 2026-11-28T21:07:26Z؛ الفرع railway-deployment؛ [الالتزام b8e08d0](https://github.com/7eaur/linksoft/commit/b8e08d03def0a2c1b4d478aaa7c5f9f740b56fbd)؛ الأب 67e8c251f990836a8dd4b44a0a43a0e867e5f83e.
- السبب والأثر: توثيق مختصر على فرع النشر واستعادة ملف نتيجة PHPUnit المتعقب؛ هذا ليس تعديلًا وظيفيًا.
- نتيجة الاختبار: تقرير الوكيل 8 اختبارات Feature و17 assertion على MySQL محلي مؤقت؛ لم يثبت فشل الاختبارات قبل الإصلاح. النشر 82ece133-b0e3-4faf-8822-4b779f9ec32f SUCCESS، القوائم الحية JSON فارغة و/ top-ups (بدون المسافة) و/cards يعيدان 200؛ لا دخول حقيقي أو اختبار بصري كامل. التراجع بعكس الالتزام بعد اختبار تبعياته دون إعادة استيراد البيانات.

### `docs/CHANGELOG.md`

added، +18 / -0. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -0,0 +1,18 @@
+# Change history (railway-deployment)
+
+Entries are appended newest last. The e20c272 (419 login) entry is recorded separately by the project owner and is intentionally not duplicated here. Exact patch for each entry: `git show <commit>`.
+
+## 6d094a62 - Purge vendor demo cache/sessions/logs from storage
+- Actor: Railway agent. Reason: the header menu showed "Live Streaming (4)", "China Direct (4)" etc. while every list page and `/direct-topup/list`, `/card/list` returned empty data. The repository ships a file cache (`storage/framework/cache/data/34/78/3478...`, expiry 9999999999) containing a serialized `cat_data` Category collection; `start.sh` copied it into the `/data` volume and `getHeaderMenuData` read it instead of the database (live categories table has none of these rows).
+- Patch ranges: `Dockerfile` line 9 (purge cache/sessions/views/logs and the Firebase JSON from the image); `railway/start.sh` lines 28-33 (one-time purge of the same files inside `/data/storage`, guarded by `/data/.demo-cache-purged`). No database change.
+- Tests: image builds; start.sh passes `sh -n`; live verification below.
+
+## 7774d51e - Live visible-product counts; consistent top-up predicate; cache invalidation
+- Actor: Railway agent. Reason: `categories.active_children` is maintained by a queued job (`QUEUE_CONNECTION=database`, no worker) so it can be stale.
+- Patch ranges: `app/Models/Category.php` 16-43 (`booted()` forgets `cat_data`; `withLiveCounts()`); `app/Helpers/helpers.php` 858; `CardController.php` 31-32 and 65-66; `TopUpController.php` 35, 46 (`whereHas('activeServices')`, same predicate as `getDirectTopUp`), 76, 79.
+- Tests: `tests/Feature/CategoryLiveCountTest.php` (4 tests, local MySQL with install.sql, stale count 4 vs live 0/1).
+
+## 67e8c251 - 404 instead of 500 on two public routes
+- Actor: Railway agent. Reason: route sweep returned 500 for `GET /blog-details` (no slug) and `GET /supported-currency?gateway=<unknown>`.
+- Patch ranges: `Frontend/BlogController.php` 51-53; `User/DepositController.php` 22.
+- Tests: `tests/Feature/PublicEdgeStatusTest.php`; full `tests/Feature` 8 tests / 17 assertions OK.
```

### `project/project/.phpunit.result.cache`

modified، +1 / -1. مواضع الأسطر في @@؛ الفرق الأصلي:

```diff
@@ -1 +1 @@
-{"version":1,"defects":{"Tests\\Feature\\PublicEdgeStatusTest::test_post_without_csrf_is_419_and_admin_requires_login":7},"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.09,"Tests\\Feature\\CategoryLiveCountTest::test_live_counts_override_stale_stored_counts":0.017,"Tests\\Feature\\CategoryLiveCountTest::test_card_json_and_pages_agree":0.248,"Tests\\Feature\\CategoryLiveCountTest::test_header_menu_shows_live_count":0.099,"Tests\\Feature\\CategoryLiveCountTest::test_category_cache_is_dropped_on_change":0.006,"Tests\\Feature\\PublicEdgeStatusTest::test_blog_details_without_slug_is_404":0.032,"Tests\\Feature\\PublicEdgeStatusTest::test_supported_currency_unknown_gateway_is_404":0.014,"Tests\\Feature\\PublicEdgeStatusTest::test_post_without_csrf_is_419_and_admin_requires_login":0.272,"Tests\\Feature\\PublicEdgeStatusTest::test_admin_dashboard_requires_login":0.009}}
\ No newline at end of file
+{"version":1,"defects":[],"times":{"Tests\\Unit\\ExampleTest::test_that_true_is_true":0.194,"Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response":0.279}}
\ No newline at end of file
```

## R13 — تثبيت سجل المخاطر وخريطة العمل

تمت مراجعة المهام المجدولة والخلفية من المصدر عند b8e08d03def0a2c1b4d478aaa7c5f9f740b56fbd وتسجيل الأدلة والفرضيات في [KNOWN-ISSUES.md](KNOWN-ISSUES.md) وخارطة المراحل في [PROJECT-ROADMAP.md](PROJECT-ROADMAP.md). هذه ملاحظات وليست إصلاحات. طلب تكليف الوكيل بتجهيز worker/scheduler رُفض بسبب Agent usage limit reached؛ لا زيادة للحد أو خطة الحساب، ولم تُشغل الخدمات الجديدة. لا تغيير في كود الإنتاج من هذا التحديث التوثيقي.

## R14 — طلب تغيير كلمة مرور الإدارة

طلب المستخدم تغيير كلمة مرور حساب admin. تعذر الوصول المباشر إلى واجهة التطبيق من بيئة التنفيذ، وحُظر تنفيذ أمر إعادة التعيين عبر Railway قبل تعديل إعدادات pre-deploy. أُنشئ متغير مؤقت ADMIN_PASSWORD_RESET_ONCE دون نشر ثم أُفرغ فورًا دون نشر؛ تحققنا من عدم وجود أمر pre-deploy أو تغييرات staged. لم تُغير كلمة المرور في قاعدة البيانات، ولم يُعد نشر التطبيق أو يُعدل الكود. المسار الموصى به: تغيير كلمة المرور من إعدادات حساب الإدارة بعد المصادقة الطبيعية. لا تحفظ أي كلمة مرور في Git. كلمة المرور السهلة لا تصلح لموقع عام.

## R15 — تتبع إعدادات اللغة وترجمة API

مراجعة قراءة فقط لنسخة railway-deployment عند b8e08d03def0a2c1b4d478aaa7c5f9f740b56fbd؛ وثقت نتائجها في [LOCALIZATION-SYSTEM.md](LOCALIZATION-SYSTEM.md). تبين أن ملف en.json الأصلي يحوي مفتاحين فقط، وإضافة اللغة تنسخ JSON دون ترجمة DB، وAzure هو المزود المسجل، بينما Google غير مكتمل. توجد مخاطر صلاحيات واستمرارية JSON وإعداد .env في Railway واتجاه القوالب واختيار اللغة في الكاش. لم تُجر اتصالات API أو إضافة لغة أو تعديل كود الإنتاج أو فرع التعريب.

## R16 — استكمال إدارة اللغات والترجمة في فرع التعريب

- وقت التوثيق 2026-11-28T22:01:36Z، المنفذ Codex في Work.
- الفرع `work/ar-localization`، الأساس `f5e47f59022b477455ca7f89559eefb0786434d5`، [التعديل المصدر](https://github.com/7eaur/linksoft/commit/29b5150acf4ee726872be1f273b913714c2de29c)، [تقرير القبول](https://github.com/7eaur/linksoft/blob/29b5150acf4ee726872be1f273b913714c2de29c/docs/localization/report.md)، [طلب المراجعة](https://github.com/7eaur/linksoft/pull/1).
- السبب كانت الإدارة تنسخ وتعدّل ملفات JSON داخل الحاوية وتكتب الإعدادات في `.env`، ما يخاطر بفقد التعديلات عند استبدال الحاوية. لم يكن مسار الاستيراد الآلي يتحقق من نجاح الترجمة كاملة أو يحمي القيم اليدوية.

| الملف، تحت `project/project` ما لم يُذكر | سبب التغيير وأثره |
| --- | --- |
| `database/migrations/2026_11_29_000000_create_language_catalog_overrides.php` | أضاف جدولًا دائمًا، بصف JSON لكل معرف لغة ومفتاح خارجي يحذف قيمها مع حذفها. |
| `app/Services/LocalizationService.php` | دمج القاموس المرفق وتعديلات قاعدة البيانات، مع دعم لغات قديمة لها ملفات أساس محلية، والتحقق من المفاتيح والمتغيرات والوسوم، وحفظ الفروق فقط. تمنع أقفال الصفوف والتأكد من نسخة القاموس الكتابة فوق التعديلات المتزامنة. |
| `app/Translation/CatalogLoader.php`، `app/Providers/AppServiceProvider.php` | ربط دمج قاموس JSON بمحمّل Laravel مع الحفاظ على قواميس PHP والمورّد. يظل القاموس المرفق قابلًا للقراءة قبل ترحيل الجدول. |
| `app/Http/Controllers/Admin/LanguageController.php` | نفّذ إنشاء اللغات وتعيين الافتراضية وتغيير الإعلامات وإعادة تسمية لغة إضافية داخل معاملات، وحافظ على قوالب الإشعارات عند تغيير الرمز. حمى العربية والإنجليزية، ورفض حذف لغة افتراضية أو مرتبطة ببيانات. أضاف حفظ الكلمات الفردي، واستعادة القيمة المرفقة، واستيراد الناقص والاستبدال الصريح، وفعّل معالج المسار القديم لإضافة المفتاح. |
| `app/Http/Controllers/Api/HomeController.php`، `app/Http/Middleware/Language.php`، `app/Http/Middleware/ValidateRequestData.php` | أتاح القاموس الفعلي عبر API مع شكل الاستجابة السابق، واستخدم الافتراضية النشطة للزيارات الجديدة بعد تهيئة العربية، وحافظ على قيم حقول القاموس في المسارات الخاصة بها لتتحقق منها الخدمة بدل تعديلها قبل التحقق. |
| `app/Services/Translate/BaseTranslateService.php`، `app/Services/Translate/AzureTranslateService.php` | ربط المزود بتهيئة الخادم، وحدّ حجم الدفعات والمهل، وحمى المتغيرات والوسوم. تحقق من اكتمال النتيجة ولغة الهدف وأجرى الحفظ بعد نجاح كل الدفعات. بقيت ترجمة كلمة واحدة معاينة قبل قرار الحفظ. |
| `app/Http/Controllers/Admin/TranslateAPISettingController.php`، `config/generalsettings.php`، `resources/views/admin/translate_controls/{index,translate_api_config}.blade.php` | استبدل تحرير `.env` من اللوحة بفحص حالة الإعداد وعرض متغيرات الاستضافة المطلوبة دون كشف قيمها. أُبقي مسار POST السابق برسالة إرشاد. بقي Google خارج خيارات التشغيل. |
| `resources/views/admin/language/{list,edit,keywords}.blade.php` | حماية إجراءات اللغات الأساسية، إصلاح قراءة حالة اللغة، تصحيح بحث جدول الكلمات وقراءة بيانات التعديل دون تحويل نوعها، وإصلاح استدعاء Notiflix بعد نجاح الحفظ. |
| `resources/views/admin/language/components/{auto_translate_keyword_modal,delete_keyword_modal,edit_keyword_modal,import_keyword_modal}.blade.php` | استخدام روابط الصف المولّدة وترميز مفاتيح الترجمة ذات الرموز الخاصة، وتوضيح إجراءات المعاينة والاستبدال والاستعادة والأخطاء في النوافذ. |
| `resources/lang/{ar,en}.json`، `resources/views/admin/control_panel/components/sidebar.blade.php` | أكمل الصياغات المكتشفة في Blade، وشملت التوثيق وإدارة اللغة، وأضاف التسميات والأوصاف المولّدة من إعدادات لوحة الإدارة وضبط المفتاح عند غياب اللاحقة. كلا القاموسين يضم 2,151 مفتاحًا. |
| `assets/global/css/localization.css`، `resources/views/admin/layouts/header.blade.php`، `resources/views/components/locale-switch.blade.php` | صحّح المحاذاة المنطقية لقسم إجراءات ترويسة الإدارة وأبقى زر اللغة داخل الترويسة على الهاتف بأيقونة ذات تسمية وصول. |
| `tests/Feature/LanguageManagementTest.php` | أضاف خمسة اختبارات تغطي صلاحيات الإدارة ودورة اللغة والافتراضية والارتباطات والقاموس عبر API والاستيراد وحماية القيم اليدوية، مع فشل دفعة Azure واستعادة متغيرات النص واختبار مصدر إصدار جديد إلى جانب تعديل محفوظ. |
| `docs/localization/{progress,report}.md` ولقطتا `language-keywords-ar-desktop.webp` و`language-provider-ar-mobile.webp` | وثّق التنفيذ والتهيئة والترحيل والرجوع وحالات الاختبار والمتبقي للقبول وأرفق دليل Chromium. |

نجحت حزمة PHPUnit كاملة بـ16 اختبارًا و2,612 تحققًا. التحقق المحلي شمل PHP 8.2.32 وMariaDB وApache وChromium. اختُبرت إدارة الكلمات على الحاسوب وإعدادات Azure على الهاتف، وأُعيدت قراءة تعديل محفوظ من API عبر عملية Apache جديدة ومجلد عام منفصل. اختُبرت استجابة Azure وهميًا، ومنها فشل 429 في الدفعة الثانية مع بقاء القاموس كما كان. لم تُستخدم مفاتيح مزود حقيقي أو مدفوعات فعلية. لم يُنفذ أي نشر أو تغيير إعدادات Railway. بقي التحقق من صورة Docker ومراجعة المحتوى التحريري المخزن وإكمال المرور على جميع الصلاحيات وتدفقات الدفع والاسترداد.

ترحيل جدول التعديلات منفصل. يمكن التراجع عن الكود مع إبقاء الجدول. يُصدَّر قبل تنفيذ التراجع عن ترحيله. لا يقرأ الترحيل تغييرات JSON من حاويات سابقة، فتحتاج ملفاتها المعدلة إلى نسخة ومقارنة قبل إيقافها.

### الفرق ومواضع الأسطر

يعرض [فرق Git الكامل](https://github.com/7eaur/linksoft/commit/29b5150acf4ee726872be1f273b913714c2de29c.diff) النص الحرفي قبل التعديل وبعده لجميع الكتل. الأمثلة التالية توضح ثلاثة مواضع ترتبط مباشرة بمشكلات التسليم.

```diff
-            BasicService::setEnv($env);
-        BasicService::setEnv($env);
+        $this->app->extend('translation.loader', fn ($loader, $app) => new \App\Translation\CatalogLoader($loader, $app->make(\App\Services\LocalizationService::class)));
-                        Notiflix.Block.Remove('.pulse-loader');
+                        Notiflix.Block.remove('.pulse-loader');
```

| مسار المستودع | مواضع Git قبل وبعد |
| --- | --- |
| `docs/localization/progress.md` | `-8 +8, -12 +12` |
| `docs/localization/report.md` | `-3 +3, -12 +12, -46,0 +47,27, -49 +76, -52 +79, -70,0 +98,2` |
| `docs/localization/screenshots/language-keywords-ar-desktop.webp` | WebP |
| `docs/localization/screenshots/language-provider-ar-mobile.webp` | WebP |
| `project/project/app/Http/Controllers/Admin/LanguageController.php` | `-7 +7,2, -9,3 +10,5, -16,0 +20,4, -19,2 +26, -25,2 +31, -31,9 +36,2, -41,31 +39,11, -73,3 +51 … -295,6 +303,4, -303 +309, -305,8 +311` |
| `project/project/app/Http/Controllers/Admin/TranslateAPISettingController.php` | `-6,3 +6, -12,2 +10,3, -17,3 +16, -24,9 +21,2, -35 +25, -37,27 +27, -68,7 +32, -77 +35,6` |
| `project/project/app/Http/Controllers/Api/HomeController.php` | `-47,7 +47` |
| `project/project/app/Http/Middleware/Language.php` | `-25 +25,4` |
| `project/project/app/Http/Middleware/ValidateRequestData.php` | `-20,0 +21,4` |
| `project/project/app/Providers/AppServiceProvider.php` | `-27 +27` |
| `project/project/app/Services/LocalizationService.php` | `-5 +5,4, -9,13 +12,6, -23 +19,6, -26 +27, -28,4 +29,3, -33,2 +33,7, -36 +41,2, -39 +45 … -67 +165,9, -69,5 +175,2, -75 +178,38` |
| `project/project/app/Services/Translate/AzureTranslateService.php` | `-4,4 +3,0, -8,0 +5,4, -10 +10,3, -11,0 +14, -13,4 +16,10, -18,3 +27,19, -23,6 +48,12, -30,13 +61,2 … -76 +110,2, -77,0 +113,12, -79,0 +127,4` |
| `project/project/app/Services/Translate/BaseTranslateService.php` | `-5,6 +5, -12 +7,5, -13,0 +13,3, -16 +18, -18,2 +20,7, -21 +28` |
| `project/project/app/Translation/CatalogLoader.php` | `-0,0 +1,37` |
| `project/project/assets/global/css/localization.css` | `-122,0 +123,12` |
| `project/project/config/generalsettings.php` | `-66 +66` |
| `project/project/database/migrations/2026_11_29_000000_create_language_catalog_overrides.php` | `-0,0 +1,22` |
| `project/project/resources/lang/ar.json` | `-1771 +1771,382` |
| `project/project/resources/lang/en.json` | `-1771 +1771,382` |
| `project/project/resources/views/admin/control_panel/components/sidebar.blade.php` | `-38 +38` |
| `project/project/resources/views/admin/language/components/auto_translate_keyword_modal.blade.php` | `-15 +15,5` |
| `project/project/resources/views/admin/language/components/delete_keyword_modal.blade.php` | `-12 +12, -14 +14, -18,2 +17,0, -21 +19` |
| `project/project/resources/views/admin/language/components/edit_keyword_modal.blade.php` | `-21 +21,2, -25,0 +27` |
| `project/project/resources/views/admin/language/components/import_keyword_modal.blade.php` | `-30,2 +30,5` |
| `project/project/resources/views/admin/language/edit.blade.php` | `-130 +130` |
| `project/project/resources/views/admin/language/keywords.blade.php` | `-17 +17, -26,0 +27,3, -30 +33, -42,0 +46, -46,0 +51,2, -50,0 +57, -60 +67, -88 +95,2 … -275,0 +277, -286 +288, -290 +292,2` |
| `project/project/resources/views/admin/language/list.blade.php` | `-4,0 +5,3, -63 +66, -84 +87` |
| `project/project/resources/views/admin/layouts/header.blade.php` | `-110 +110` |
| `project/project/resources/views/admin/translate_controls/index.blade.php` | `-2 +2, -5,20 +5,2, -29,85 +11,4, -115,11 +15,0, -129 +18,0, -131,15 +19,0` |
| `project/project/resources/views/admin/translate_controls/translate_api_config.blade.php` | `-2 +2, -5,18 +5,2, -26,85 +10,11, -115 +24,0, -117,20 +25,0` |
| `project/project/resources/views/components/locale-switch.blade.php` | `-6 +6,6` |
| `project/project/tests/Feature/LanguageManagementTest.php` | `-0,0 +1,194` |

## R17 — تعريب الرسائل والتبديل بين RTL وLTR على الشاشات الضيقة

- وقت التوثيق 2026-11-28T22:26:50Z، المنفذ Codex في Work. الفرع `work/ar-localization` والأب `29b5150acf4ee726872be1f273b913714c2de29c`.
- [التعديل المصدر](https://github.com/7eaur/linksoft/commit/83179dfcb945d677bee39a198475aa6fb5587708) · [الفرق الكامل قبل وبعد](https://github.com/7eaur/linksoft/commit/83179dfcb945d677bee39a198475aa6fb5587708.diff) · [التقرير واللقطات](https://github.com/7eaur/linksoft/blob/83179dfcb945d677bee39a198475aa6fb5587708/docs/localization/report.md).
- السبب: بقيت رسائل مركبة ونصوص JavaScript خارج القاموس. رصد Chromium استرجاع اللغة القديمة عند تبديل اللغة أثناء نشاط الصفحة. عند 320 بكسل خرج زر اللغة في ترويسة الإدارة بالإنجليزية وغطّى زر المظهر العائم نص لوحة العميل.

| المساحة | التغيير |
| --- | --- |
| سياق اللغة | يكتب `app/Http/Middleware/Language.php` تفضيل اللغة الصريح في ملف تعريف ارتباط يعامله Laravel كملف مشفّر ومحجوب عن JavaScript وبمدة الجلسة. يأخذ الطلب الجديد به قبل قراءة الجلسة إذا كانت اللغة صالحة. يستخدم `Admin/LanguageController.php` الآلية نفسها عند إعادة تسمية لغة مختارة. |
| قواميس الواجهة | أُضيفت 199 عبارة إلى كل من `resources/lang/ar.json` و`en.json`، فبلغت 2,350 مفتاحًا، منها رسائل الإعدادات والأدوار والطلبات والسحب وحساب العميل والشراء والتحقق وتذاكر الدعم وSEO التجريبي. بقي المفتاحان `lang` و`dir` في HTML مرتبطين باللغة، وعقود API على حالها. |
| الرسائل المركّبة | استخدمت متحكمات الإدارة والعميل والدفع متغيرات `:status` و`:field` و`:time` بدل تركيب جمل إنجليزية. استخدمت شاشات SEO وKYC وملف المستخدم متغيرات للأسماء. رُبطت رسائل النماذج بالكتالوج من موضع الإنشاء. |
| واجهة المتجر والدفع | عُرّبت تنبيهات تفاصيل البطاقة ونسخ توثيق API في القالبين ورسائل الدفع في CinetPay ونسخ عنوان الدفع الرقمي. استُخدم `Js::from` لتمرير تنبيهات القوالب إلى JavaScript. عُزل اتجاه عنوان الدفع الرقمي. لم تتغير حالات المعاملة أو إعدادات بوابات الدفع. |
| الإدارة | عُرّبت عناوين الحقول والمساعدة والتنقل والفلاتر وحركة الطلبات. تتبع أسماء الشهور لغة العرض، وتتحرك محاذاة عنوان الرسم ووسيلة الإيضاح حسب اتجاهه. يحمل `layouts/locale-styles.blade.php` ملف التخطيط في الاتجاهين بعد أن كان تحميله مقتصرًا على RTL. يضغط `localization.css` الترويسة عند أقل من 576 بكسل ويضبط حشوات ومسافات العناصر دون إلغاء زر اللغة. صُحح اتجاه فاصل مسار التنقل في العربية وموضع زر القائمة الجانبية على الهاتف. |
| حساب العميل | أصبحت أيقونة اللغة مدمجة على الهاتف. نُقل زر المظهر إلى شريط الإجراءات بعرض صغير، وأصبح موضع اللوحة يتبع اتجاه الصفحة. يغلق المفتاح Escape اللوحة ويعيد التركيز إلى الزر. ضُبط التفاف القيم الطويلة وعرض القوائم. |
| المقالات | تهيئة `ArabicDemoArticleSeeder` اختيارية. تضيف ملفات العرض العربية عند مطابقة بصمة عنوان ومحتوى من قاعدة المصدر. تفحص وجود سجل عربي مسبقًا ولا تكتب فوقه. ملفات المحتوى لا تُرسل إلى أي مزود. |
| الأدلة | أُضيف اختبار يحاكي جلسة قديمة بعد اختيار الإنجليزية. وثّق `docs/localization/{report,progress}.md` الفحوص والقيود ولقطات 320 بكسل. |

أمثلة من الفرق الحرفي (يحتوي رابط الفرق على سائر الكتل):

```diff
-        $locale = session('lang');
+        $preference = Cookie::queued(self::PREFERENCE_COOKIE)?->getValue() ?? request()->cookie(self::PREFERENCE_COOKIE);
+        $locale = is_string($preference) && $this->canSelect($preference) ? $preference : session('lang');
-        Notiflix.Notify.success("@lang(session('success'))");
+        Notiflix.Notify.success({{ Js::from(__(session('success'))) }});
```

التحقق على PHP 8.2.32 وApache وMariaDB وChromium. فُحصت 633 مسارًا ونجحت حزمة PHPUnit كاملة بـ17 اختبارًا و2,840 تحققًا. تكررت تهيئة المقالات وبقي عدد الترجمات العربية 6. نجح 240 عرضًا في Chromium على 320 و390 و1,440 بكسل باللغتين والقوالب المسجلة. نجح التبديل من عناصر الموقع في المتجر والإدارة وحساب العميل واختبار إغلاق لوحة المظهر بـEscape. لم تظهر أخطاء تحميل أصول أو أخطاء JavaScript أو تمدد أفقي في مصفوفة الاختبار.

تعذر بدء إحدى دورات Apache بسبب ملف PID بقي من عملية الاختبار؛ عُزلت ملفات PID لأداة الاختبار لكل تشغيل. تتضمن قاعدة التثبيت سياسات تجريبية تحمل أسماء جهات مختلفة. بقي اعتماد محتوى السياسات والمحتوى المخصص واختبار بوابات الدفع الفعلية في بيئتها المصرح بها. لم تُطبّق التهيئة على الاستضافة الرئيسية. يمكن عكس الالتزام مع الإبقاء على مقالات الاختبار بالعربية. تُراجع قاعدة البيئة قبل حذف أي سجل أضيف بالتهيئة.

### مواقع الكتل بحسب Git

| مسار المستودع | أسطر قبل وبعد |
| --- | --- |
| `docs/localization/progress.md` | `-8 +8, -12 +12,3` |
| `docs/localization/report.md` | `-3 +3, -12 +12, -73,0 +74,16, -76,2 +92,2, -88,0 +105` |
| `docs/localization/screenshots/r17-admin-ar-320.webp` | `WebP` |
| `docs/localization/screenshots/r17-admin-en-320.webp` | `WebP` |
| `docs/localization/screenshots/r17-customer-ar-320.webp` | `WebP` |
| `docs/localization/screenshots/r17-store-ar-320.webp` | `WebP` |
| `docs/localization/screenshots/r17-store-en-320.webp` | `WebP` |
| `project/project/app/Http/Controllers/Admin/CurrencyController.php` | `-164 +164` |
| `project/project/app/Http/Controllers/Admin/LanguageController.php` | `-101 +101` |
| `project/project/app/Http/Controllers/Admin/Module/CardController.php` | `-248 +248` |
| `project/project/app/Http/Controllers/Admin/Module/CardServiceController.php` | `-208 +208` |
| `project/project/app/Http/Controllers/Admin/Module/CategoryController.php` | `-190 +190` |
| `project/project/app/Http/Controllers/Admin/Module/TopUpController.php` | `-220 +220` |
| `project/project/app/Http/Controllers/Admin/Module/TopUpServiceController.php` | `-198 +198` |
| `project/project/app/Http/Controllers/PaymentController.php` | `-177 +177` |
| `project/project/app/Http/Controllers/User/HomeController.php` | `-191 +191` |
| `project/project/app/Http/Controllers/User/KycVerificationController.php` | `-85 +85` |
| `project/project/app/Http/Controllers/User/PayoutController.php` | `-257 +257, -372 +372` |
| `project/project/app/Http/Controllers/User/SupportTicketController.php` | `-96 +96, -99 +99, -103 +103, -181 +181, -184 +184, -188 +188` |
| `project/project/app/Http/Controllers/User/VerificationController.php` | `-79 +79, -101 +101, -112 +112, -142 +142, -155 +155, -163 +163, -173 +173` |
| `project/project/app/Http/Middleware/Language.php` | `-7,0 +8, -12,0 +14,2, -25 +28,3, -51,0 +57` |
| `project/project/assets/global/css/localization.css` | `-60,0 +61,11, -128,0 +140,8, -129,0 +149, -131,3 +151,70` |
| `project/project/database/seeders/ArabicDemoArticleSeeder.php` | `-0,0 +1,44` |
| `project/project/resources/lang/ar.json` | `-2152 +2152,200` |
| `project/project/resources/lang/ar/demo-articles.php` | `-0,0 +1,100` |
| `project/project/resources/lang/en.json` | `-2152 +2152,200` |
| `project/project/resources/views/admin/auth/login.blade.php` | `-85 +85` |
| `project/project/resources/views/admin/auth/passwords/reset.blade.php` | `-11 +11` |
| `project/project/resources/views/admin/card/order/index.blade.php` | `-380 +380` |
| `project/project/resources/views/admin/card/seo.blade.php` | `-25 +25` |
| `project/project/resources/views/admin/control_panel/components/sidebar.blade.php` | `-6 +6` |
| `project/project/resources/views/admin/control_panel/firebase_config.blade.php` | `-363 +363` |
| `project/project/resources/views/admin/frontend_management/manage-menu.blade.php` | `-284,2 +284,2, -301 +301` |
| `project/project/resources/views/admin/frontend_management/page/seo.blade.php` | `-2 +2, -16 +16, -19 +19, -29 +29` |
| `project/project/resources/views/admin/kyc/edit.blade.php` | `-17 +17, -27 +27` |
| `project/project/resources/views/admin/kyc/list.blade.php` | `-147 +147, -152 +152, -156 +156` |
| `project/project/resources/views/admin/layouts/app.blade.php` | `-203 +203, -209 +209, -215 +215` |
| `project/project/resources/views/admin/layouts/header.blade.php` | `-224,2 +224,2` |
| `project/project/resources/views/admin/layouts/sidebar.blade.php` | `-558 +558, -627 +627, -633 +633, -638 +638` |
| `project/project/resources/views/admin/partials/dashboard/order-figure.blade.php` | `-52,2 +52,2, -66 +66, -68 +68, -73 +73, -80 +80` |
| `project/project/resources/views/admin/payment_methods/edit.blade.php` | `-121 +121` |
| `project/project/resources/views/admin/review/index.blade.php` | `-178 +178` |
| `project/project/resources/views/admin/sellPostList/edit.blade.php` | `-329 +329` |
| `project/project/resources/views/admin/topUp/order/index.blade.php` | `-382 +382` |
| `project/project/resources/views/admin/topUp/seo.blade.php` | `-25 +25` |
| `project/project/resources/views/admin/user_management/add_user.blade.php` | `-146,2 +146,2` |
| `project/project/resources/views/admin/user_management/card-order.blade.php` | `-308 +308` |
| `project/project/resources/views/admin/user_management/components/preferences_section.blade.php` | `-14,2 +14,2` |
| `project/project/resources/views/admin/user_management/edit_user.blade.php` | `-18 +18, -34 +34, -229 +229` |
| `project/project/resources/views/admin/user_management/topUp-order.blade.php` | `-312 +312` |
| `project/project/resources/views/admin/user_management/user_activity.blade.php` | `-30 +30` |
| `project/project/resources/views/components/locale-switch.blade.php` | `-7 +7` |
| `project/project/resources/views/failed.blade.php` | `-24 +24` |
| `project/project/resources/views/layouts/locale-styles.blade.php` | `-1,3 +1` |
| `project/project/resources/views/mobile-payment/crypto.blade.php` | `-20 +20, -42 +42` |
| `project/project/resources/views/mobile-payment/layout.blade.php` | `-72 +72, -78 +78, -84 +84` |
| `project/project/resources/views/payment/cinetpay.blade.php` | `-101 +101, -105 +105` |
| `project/project/resources/views/themes/dark/frontend/card/details.blade.php` | `-180 +180, -192 +192, -205 +205` |
| `project/project/resources/views/themes/dark/partials/docx/sidebar.blade.php` | `-184 +184` |
| `project/project/resources/views/themes/dark/partials/flash-message.blade.php` | `-3 +3, -9 +9, -15 +15` |
| `project/project/resources/views/themes/dark/partials/user/customSidebar.blade.php` | `-1 +1, -12 +12,2, -137,2 +138,3, -140,3 +142,14, -145,3 +158,4, -162 +176` |
| `project/project/resources/views/themes/dark/partials/user/daybreak/flash-message.blade.php` | `-4 +4, -10 +10, -16 +16` |
| `project/project/resources/views/themes/dark/partials/user/daybreak/topbar.blade.php` | `-30 +30,2` |
| `project/project/resources/views/themes/dark/partials/user/mobile-theme-toggle.blade.php` | `-0,0 +1,6` |
| `project/project/resources/views/themes/dark/partials/user/nightfall/flash-message.blade.php` | `-4 +4, -10 +10, -16 +16` |
| `project/project/resources/views/themes/dark/partials/user/nightfall/topbar.blade.php` | `-23 +23,2` |
| `project/project/resources/views/themes/dark/user/daybreak/api-key.blade.php` | `-98 +98, -113 +113` |
| `project/project/resources/views/themes/dark/user/nightfall/api-key.blade.php` | `-84 +84, -98 +98` |
| `project/project/resources/views/themes/light/frontend/card/details.blade.php` | `-151 +151, -162 +162, -175 +175` |
| `project/project/resources/views/themes/light/partials/docx/sidebar.blade.php` | `-184 +184` |
| `project/project/resources/views/themes/light/partials/flash-message.blade.php` | `-3 +3, -9 +9, -15 +15` |
| `project/project/tests/Feature/LanguageManagementTest.php` | `-60,0 +61,9` |

## R18 — سياسات المعاينة وتعريب حركة المحفظة

- وقت التوثيق 2026-11-28T22:36:40Z، المنفذ Codex في Work. الفرع `work/ar-localization` والأب `83179dfcb945d677bee39a198475aa6fb5587708`.
- [التعديل المصدر](https://github.com/7eaur/linksoft/commit/ab36a597d1dd0aa7a89dac0202af1e11f5a1967e) · [الفرق الحرفي الكامل](https://github.com/7eaur/linksoft/commit/ab36a597d1dd0aa7a89dac0202af1e11f5a1967e.diff) · [التقرير واللقطات](https://github.com/7eaur/linksoft/blob/ab36a597d1dd0aa7a89dac0202af1e11f5a1967e/docs/localization/report.md).
- مراجعة المنشور: أظهرت قراءة حالة Railway أن آخر إصدار ناجح لخدمة تطبيق Linksoft هو `b8e08d03` على `railway-deployment`. موجود في تاريخ فرع العمل، لذلك لم يلزم دمج أو نشر.

| المساحة | التغيير |
| --- | --- |
| المحتوى | أضاف `ArabicDemoPolicySeeder.php` ترجمات ست نسخ من ثلاث صفحات مرفقة في القالبين. تُقبل بصمة عنوان ومحتوى معروفة من مصدر التثبيت للغة الإنجليزية فقط. يُقفل سجل العربية أثناء العمل ولا يُحدّث أي صف عربي موجود. ملف `demo-policies.php` يحفظ صياغات المعاينة وأسماء الجهات والحقول غير المعبأة من المصدر. لا ترحيل للمخطط. |
| عرض المستند | يحمل `FrontendController.php` علاقة لغة تفاصيل الصفحة. تمرر `Frontend.php` اللغة إلى قالبَي `support.blade.php`. يطابق المستند لغة النص واتجاهه عند الرجوع للإنجليزية. تعزل قواعد `localization.css` عرض الصور والوسائط والقوائم والنصوص الطويلة. يترجم إشعار ملفات الارتباط في القالبين قبل اختصار النص. |
| المعاملات | يترجم `Transaction::localizedRemarks()` صيغ الدفع القديمة المعروفة عبر مفاتيح الطلب ووسيلة الدفع، مع دعم رد المبلغ وتعديلات رصيد المحفظة. يحافظ على أسماء بوابات الدفع وملاحظات السجلات الأصلية. استخدمته جداول الإدارة وحساب العميل ودالة ملف المستخدم، وخرجت خانة الوصف في DataTables من أعمدة HTML الخام. بقي عقد API والتخزين والبحث عن نص السجل قائمًا. |
| شراء البطاقة والسلة | أعاد `Frontend/CardController.php` رسائل الطلب الفردي المترجمة، وصحح `Frontend/CartController.php` حقل `message` في استجابتي فشل تعديل السلة والحذف. زاد القاموسان ستة مفاتيح إلى 2,356 مفتاحًا لكل لغة. |
| الاختبارات والوثائق | غطى `LocalizationAcceptanceTest.php` حفظ صياغة سياسة مخصصة وتكرار التهيئة والرجوع إلى الإنجليزية، وتفعيل نموذج التسجيل مؤقتًا داخل معاملة معزولة، ورفض الرصيد غير الكافي، والدفع من المحفظة، ورفض الاسترداد للدور المحدود وإتاحته لمسؤول الطلبات. يوثق التقرير ونسختا لقطة الهاتف اللغات والقيود. |

أمثلة من الفرق الحرفي، وسائر الكتل في رابط الالتزام:

```diff
-        return response()->json(['status' => false, 'message', __('Something went wrong')]);
+        return response()->json(['status' => false, 'message' => __('Something went wrong')]);
-                return $item->remarks;
+                return $item->localizedRemarks();
```

نجحت حزمة PHP 8.2.32 على MariaDB بـ20 اختبارًا و2,904 تحققات. نجح 36 عرضًا في Chromium على خادم Apache عبر اللغتين والقالبين وعروض 320 و390 و1,440 بكسل. كانت إحدى المحاولات الأولى لفحص الإنجليزية تعتمد وسم عنوان لا يستخدمه نص سياسة ملفات تعريف الارتباط الأصلي. اعتمدت الإعادة النص الظاهر للمستند مع استمرار فحص اللغة والاتجاه والعرض. لم تُجرَ مدفوعات خارجية أو إرسال إشعارات، ولم تُعدّل قاعدة بيانات Railway أو إعدادات النشر. بقي اعتماد سياسات المتجر الفعلية والتحقق من بواباته في بيئة الاختبار المناسبة. يعكس الالتزام الكود، وتُراجع الصفوف المُضافة بالتهيئة المعزولة قبل حذف أي بيانات.

### مواقع الكتل بحسب Git

| مسار المستودع | أسطر قبل وبعد |
| --- | --- |
| `docs/localization/progress.md` | `-8 +8, -13,0 +14` |
| `docs/localization/report.md` | `-3 +3, -12 +12, -89,0 +90,13, -93,2 +106,2, -105,0 +119, -116,0 +131,2` |
| `docs/localization/screenshots/r18-privacy-ar-320.webp` | `WebP` |
| `docs/localization/screenshots/r18-privacy-en-320.webp` | `WebP` |
| `project/project/app/Http/Controllers/Admin/TransactionLogController.php` | `-93 +93, -98 +98` |
| `project/project/app/Http/Controllers/Admin/UsersController.php` | `-695 +695, -700 +700` |
| `project/project/app/Http/Controllers/Frontend/CardController.php` | `-107 +107, -123 +123` |
| `project/project/app/Http/Controllers/Frontend/CartController.php` | `-95 +95, -108 +108` |
| `project/project/app/Http/Controllers/FrontendController.php` | `-44 +44, -61 +61` |
| `project/project/app/Models/Transaction.php` | `-15,0 +16,15` |
| `project/project/app/Traits/Frontend.php` | `-9,0 +10, -16 +17, -19 +20` |
| `project/project/assets/global/css/localization.css` | `-221,0 +222,21` |
| `project/project/database/seeders/ArabicDemoPolicySeeder.php` | `-0,0 +1,53` |
| `project/project/resources/lang/ar.json` | `-2351 +2351,7` |
| `project/project/resources/lang/ar/demo-policies.php` | `-0,0 +1,149` |
| `project/project/resources/lang/en.json` | `-2351 +2351,7` |
| `project/project/resources/views/admin/user_management/user_view_profile.blade.php` | `-122 +122` |
| `project/project/resources/views/themes/dark/partials/cookie.blade.php` | `-8 +8` |
| `project/project/resources/views/themes/dark/support.blade.php` | `-7 +7,4` |
| `project/project/resources/views/themes/dark/user/daybreak/transaction/index.blade.php` | `-68 +68` |
| `project/project/resources/views/themes/dark/user/nightfall/transaction/index.blade.php` | `-66 +66` |
| `project/project/resources/views/themes/light/partials/cookie.blade.php` | `-8 +8` |
| `project/project/resources/views/themes/light/support.blade.php` | `-7 +7,4` |
| `project/project/tests/Feature/LocalizationAcceptanceTest.php` | `-0,0 +1,128` |

## R19 — نشر التعريب على Railway

- وقت نجاح النشر 2026-11-28T22:52:09.521Z بتوقيت UTC. وافق صاحب المشروع على الدمج والنشر. الفرع المتصل بخدمة `linksoft-web` هو `railway-deployment`. دُمج [طلب المراجعة #1](https://github.com/7eaur/linksoft/pull/1) في [d166a51](https://github.com/7eaur/linksoft/commit/d166a513988abce8b705de057665f63a3fe04e70).
- أضاف الالتزام [8ae4e78](https://github.com/7eaur/linksoft/commit/8ae4e78dc340f071398fe00c0e9e88a3145fb558) تجهيز قاعدة البيانات عند بدء الحاوية. كان `railway/start.sh` يتحقق من جداول التثبيت ثم يشغّل Apache. أصبح يتحقق من وجود ترحيلي التعريب، ويحفظ تفريغ MySQL في وحدة تخزين التطبيق الدائمة قبل تطبيقهما، ثم يمسح مفتاح كاش قائمة اللغات. مواضع Git `@@ -20 +19,0 @@` و`@@ -40,0 +40,29 @@`. [الفرق الحرفي](https://github.com/7eaur/linksoft/commit/8ae4e78dc340f071398fe00c0e9e88a3145fb558.diff).
- ترفض خطة Railway إنشاء نسخة احتياطية من نوع Volume Backup. استُخدم بدلًا منها تفريغ منطقي داخل مجلد `/data/backups/localization` بصلاحيات وصول مقيدة. أثبت اختبار MariaDB المعزول أن فشل التفريغ يمنع تشغيل الترحيل، وأن إعادة البدء بعد النجاح لا تكرر الترحيل، وأن استيراد التفريغ يستعيد حالة الإنجليزية قبل التغيير.
- سجل Railway للإصدار `5fdb647f-bac2-4758-b2f2-a44d9b1e8c4e` أكد اكتمال التفريغ ثم نجاح ترحيلي تفعيل العربية وإنشاء جدول تعديلات القاموس، ثم نجاح بدء Apache وفحص الصحة. بقيت تهيئات المقالات والسياسات التجريبية اختيارية، واستخدم الإصدار المنشور بيانات المتجر الحالية.
- فحصت الطلبات العامة `/healthz` والرئيسية والبطاقات ودخول الإدارة بعد اتباع إعادة التوجيه، وتحميل ملف التنسيق. تحقق الفحص من العربية وRTL في جلسة جديدة، ثم الإنجليزية وLTR، ثم العودة إلى العربية في الجلسة نفسها. استُخدمت طلبات قراءة وتبديل لغة فقط.

## R20 — إنشاء بروتوكول المعرفة الهندسية وتكليفات الدراسة
إنشاء AGENTS.md و18 مجالًا معرفيًا وقوالب ومهارة وبوابات عمل وخمس مهام بنطاقات منفصلة على فرع docs/change-history. خط أساس المصدر d166a513988abce8b705de057665f63a3fe04e70. لا تعديل لملفات التطبيق أو قاعدة البيانات أو النشر. الهيكل قيد التعبئة وليس توثيقًا مكتملًا. حالة الجدولة تتحقق من خدمة المهام، لا من هذا الالتزام.

## R21 — تأسيس ذاكرة التنفيذ المتكرر
تجهيز سجلات معرفة ثابتة حسب المالك، وcheckpoint/backlog/run-log/findings/proposals/handoffs وmanifest/result لكل T1–T5، وبروتوكول استئناف وحصر تغطية. طلب المستخدم تغيير الجدولة إلى تشغيل كل مهمة مرة في الساعة على 00/12/24/36/48. حالة الجدولة تتحقق من منصة المهام؛ لا يعد الجدول نفسه إثباتًا. لا تعديل للمصدر أو قاعدة البيانات أو الاستضافة. خط الأساس d166a513988abce8b705de057665f63a3fe04e70 دون تغيير. جميع القوالب الجديدة PREPARED وليست نتائج دراسة.

## R22 — نشر ترجمة محتوى قاعدة البيانات وقوالب الإشعارات

- التحقق من الإصدار 2026-11-29T20:41:50.822Z بتوقيت UTC. النطاق تعريب محتوى Linksoft المخزن واختيار قالب الإشعار، وفق طلب صاحب المشروع واستئناف التنفيذ. دمج [طلب #2](https://github.com/7eaur/linksoft/pull/2) إلى `railway-deployment` في [f433595](https://github.com/7eaur/linksoft/commit/f433595a0ecb0e2a101b5ed372a718a4e08f3328) من [التغيير b4fefde](https://github.com/7eaur/linksoft/commit/b4fefdeb065348b9aa8da6c3909c8cd58a9d9dc9). بقي خط أساس الدراسة الهندسية المثبّت عند `d166a513`. [الفرق الحرفي](https://github.com/7eaur/linksoft/commit/b4fefdeb065348b9aa8da6c3909c8cd58a9d9dc9.diff).
- كانت العربية تغطي القواميس والقوالب، وكان بعض المحتوى المخزن يُقرأ من الإنجليزية. أضاف الترحيل صفوف العربية لقيم معروفة في أقسام المتجر والمقالات وقوالب الإشعارات، ويحمي العربية المحررة والإنجليزية. أُعيدت صياغة النبذات الغنية والنصوص المعروفة في العروض والتواصل دون تغيير الأسعار أو تواريخ العرض. بقيت السياسات التجريبية بتهيئة مستقلة.
- وحّدت `NotificationTemplate::forRecipient()` اختيار القالب حسب لغة المستلم ونوعه مع الرجوع إلى الإنجليزية. يمر كل من البريد وSMS والإشعارات داخل النظام والتنبيهات عبر الاستبدال الذي يدعم `[[code]]` و`{{code}}`. بقيت حالات تفعيل القنوات كما هي. [تفاصيل المحتوى](https://github.com/7eaur/linksoft/blob/f433595a0ecb0e2a101b5ed372a718a4e08f3328/docs/localization/database-content.md).
- نجاح محلي في 22 اختبارًا و2,918 تحققًا على PHP 8.2 وMariaDB. نجح اختبار رفض الترحيل عند فشل النسخ، واستعادة التفريغ، وعدم تكرار الإدخال. لم تُرسَل إشعارات فعلية.
- أكدت سجلات Railway نجاح النسخة الاحتياطية والترحيل وفحص الصحة. أُحصي في الإنتاج 53 كتلة محتوى و6 مقالات و26 قالب إشعار بالعربية. كما لم توجد سجلات بطاقات أو شحن أو حملات في الجداول التي أحصاها الترحيل. نجح فحص الصفحة الرئيسية في القالبين والنبذة والعرض ومقال الشحن بالعربية، ونسخة إنجليزية من الصفحة الرئيسية. تُترك صفوف الترجمة عند عكس الكود حتى لا تُحذف تعديلات المحرر.

| مسار الملف | مواضع الفرق قبل وبعد |
| --- | --- |
| `docs/localization/database-content.md` | `-0,0 +1,16` |
| `project/project/app/Models/NotificationTemplate.php` | `-32,0 +33,18` |
| `project/project/app/Traits/Notify.php` | `-26,0 +27,24, -52,6 +76,2, -69,3 +89, -80 +98, -106,4 +124, -123,3 +138, -177,5 +190,2, -201,3 +211, -212 +220, -224,4 +232, -240,3 +245, -311,2 +314,2, -316,17 +319, -405,3 +392, -409,5 +394,2, -416,7 +398, -448 +424, -460,3 +436, -524 +498, -535,3 +509, -562,6 +534,2, -582,3 +550, -593,2 +559,2` |
| `project/project/database/migrations/2026_11_29_010000_add_arabic_store_content.php` | `-0,0 +1,25` |
| `project/project/database/seeders/ArabicDemoContentSeeder.php` | `-13 +13, -15 +15, -21 +21, -24 +24, -39,0 +40, -59,2 +60,2` |
| `project/project/resources/lang/ar/demo-content.php` | `-68,0 +69,8` |
| `project/project/resources/lang/ar/store-rich-content.php` | `-0,0 +1,11` |
| `project/project/tests/Feature/ArabicStoreContentTest.php` | `-0,0 +1,62` |
| `railway/start.sh` | `-42,0 +43, -46 +47, -48 +49, -64 +65,2, -66,0 +69,2` |

## R23 — تنظيم المهام الخمس واستئناف دراسة Linksoft

- نشر الإصدار 1.3 للعمل على وحدات ذات نطاق واضح. يعتمد T2 وT3 على تسليم T1، وT4 على تسليميهما، وT5 على T4. حُفظت 13 مجموعة في `docs/00-governance/team/queue.json` قابلة للتقسيم وفق الجرد. بقيت تشغيلات المهام الخمس على رأس الساعة ثم 12 و24 و36 و48 بتوقيت عدن. حُفظت إعداداتها الجديدة وتحقق بقاء المهام الخمس مفعلة.
- استُعيد حجز T2 المنتهي مع حفظ السجل السابق، ووُثّق `Code.php` واستخدامه في قائمة الأكواد والبحث. حُفظ تسليم T1 وT2 في [f8dcb913](https://github.com/7eaur/linksoft/commit/f8dcb91354231066b5b6e89a75f201acd0b5b089). جُرّب إنشاء شجرة GitHub اعتمادًا على SHA التزام الفرع مباشرة، وتطابقت مع شجرة Git المحلية. حماية الحفظ تستخدم تحديث ref مشروطًا.
- تشغيل T3 عند الطلب نُفذ في المحادثة الحالية عبر T3-20261129T213540Z-pilot بعد حجز الكتابة [23cf41b7](https://github.com/7eaur/linksoft/commit/23cf41b7b43ffec1304c42352c98ed836f4d535f). غطى تخطيط القائمة والحقول والفلاتر والمخرجات والمكونات المشتركة من المصدر. تظل اختبارات العرض في المتصفح خارج هذه الدفعة. إصلاح روابط دليل T1 إلى مسار المصدر الكامل. لا تعديلات للتطبيق أو قاعدة البيانات أو النشر.

- تسليم الواجهة [bd378273](https://github.com/7eaur/linksoft/commit/bd378273c627f853ed4b72823d6d6e4349ab6def) ثم عقدا القائمة والبحث [9d741357](https://github.com/7eaur/linksoft/commit/9d741357777ab0b2b60eec2e85a4dcbac05c397c) ثم تدقيق النطاق الوثائقي [639e2311](https://github.com/7eaur/linksoft/commit/639e2311339676b939ca2414b835a92fb18b2ff4). قرأ التدقيق 6 ملفات مصدر مثبتة و4 أدلة تسليم وطابق 5 عناصر فهرس، واختبر بوابات الأدوار ورفض GitHub لتحديث HEAD المتقادم. فتح الجرد [7a636b49](https://github.com/7eaur/linksoft/commit/7a636b495709f60922086a015dd63f51f7c9a029) دورة الأكواد التالية بستة تعريفات مسار، ومنها الإنشاء والاستيراد والتصدير والحذف وتغيير الحالة. تحديث البروتوكول يفتح التدقيق العام بعد بتّ المجموعات السابقة. بقيت الدراسة العامة جزئية وتشغيلات المتصفح والمعاملات خارج هذا التحقق المصدري. أُنجزت الدورة التجريبية في المحادثة الحالية للتحقق من التسليم، مع بقاء التشغيل الدوري مستأنفًا بالإعدادات المحدثة.

## R24 — Seed كتالوج مؤقت بالدولار من أبديت كارد

- طلب صاحب المشروع تجهيز Seeders مباشرة، ثم اعتماد الدولار الأمريكي وإضافة عدة أقسام ومنتجات وفئات من مستودع أبديت كارد مع نسخ الصور. حُفظ التنفيذ في فرع `work/ar-localization`، الالتزام [d96381f6](https://github.com/7eaur/linksoft/commit/d96381f6132a86c142466ac42d667c6f83bd1cda)، على أساس أحدث إصدار `f433595a` مع إبقاء تعديلات التعريب السابقة. فرع النشر لم يتغير.
- أضاف `project/project/database/seeders/UpdateCardDemoSeeder.php` ضبط العملة الأساسية USD ورمز الدولار وسعر 1، وإبقاء الدولار وحده نشطًا لأن معدلات العملات السابقة تخص قاعدة قديمة. لا يحوّل مبالغ الأرصدة أو المعاملات أو المنتجات السابقة. يحفظ البيانات بمعاملة وقفل صف الإعدادات، ويُعيد استعمال نماذج المشروع وعلاقاته وأحداث الحفظ ومنطق عدّ المنتجات. لا يبدأ تلقائيًا مع الترحيلات أو النشر أو DatabaseSeeder.
- أضاف `project/project/database/seeders/data/update-card-demo.json` تعداد 5 أقسام و20 منتجًا و58 فئة سعرية. المصدر `7eaur/update_card@2d1e6aebaba3a12457ab4918508967ef10a068d6`، ملف `src/data/serviceCatalog.js`. أسماء ووصف وصور المصدر محفوظة. الأسعار والفئات مؤلفة للمعاينة، لأن المصدر يفتقر للأسعار والمخزون. 6 ألعاب و4 تطبيقات اجتماعية و5 بطاقات و3 اشتراكات وترخيصان، وحقل معرّف الحساب للشحن اليدوي.
- نسخ 20 صورة AVIF دون تحويل إلى `project/project/assets/upload/card/update-card-demo/` و`project/project/assets/upload/top-up/update-card-demo/`. كتالوج البيانات يتضمن مسار كل أصل وبصمته، والـSeeder يتحقق من وجودها وبصمتها قبل كتابة البيانات. يستعمل المنتج وخدماته النسخة المحلية نفسها.
- يحافظ على تعديلات أوصاف المنتجات والأسعار عند إعادة التشغيل، ولا يستعيد قسمًا أو بطاقة حُذفا منطقيًا. مفاتيح المطابقة هي الاسم والنوع للقسم، وslug للمنتج، والاسم والمنتج للفئة. إعادة تسمية مفاتيح التعريف تتطلب تحديث بيانات Seed قبل تشغيلها ثانية. لا ينشئ أكواد مخزون أو طلبات أو مدفوعات أو رسائل. المنتجات الجديدة تحمل ملاحظة المعاينة ووسم noindex، والتسليم الفوري معطل.
- أصلح `contents.media.button_link` للأزرار التي تشير إلى `bugfinder.net` أو `www.bugfinder.net` إلى مسارات المتجر النسبية وفق القسم. صفحات العروض تستخدم slug موجودًا، مع الرجوع إلى البطاقات، والوجهات غير المتخصصة إلى الرئيسية. أبقى روابط المتجر المخصصة وبقية حقول الوسائط.
- أضاف `project/project/tests/Feature/UpdateCardDemoSeederTest.php` ثلاث حالات اختبار و378 تحققًا للتكرار والحفاظ على الوصف والسعر والعملة والصور والفئات والروابط و80 استجابة تفاصيل منتج عبر العربية والإنجليزية والقالبين. نجحت الحزمة الكاملة 25 اختبارًا و3,296 تحققًا على PHP 8.2.32 وMariaDB. شُغّل أمر Seed الحقيقي مرتين على قاعدة محلية معزولة، وأكد USD الأساسي وخمسة أقسام وصفر روابط أزرار من نطاق Bugfinder. نجح PHP lint وdiff check، وطابقت شجرة GitHub شجرة Git المحلية.
- يشرح `docs/localization/demo-catalog.md` المحتوى والمسارات والمفاتيح وآلية التشغيل وحدود المعاينة. لا تشغيل على قاعدة الإنتاج لهذه الدفعة، ولا فحص متصفح وفق توجيه صاحب المشروع العمل بالـSeeders. إضافة مخزون أكواد حقيقي وتحديد العروض التجارية والمراجعة النهائية للأسعار مراحل تالية.

## R25 — Seed العروض والحملة والكوبونات التجريبية

- اختار صاحب المشروع مجموعة متنوعة من الخصومات المؤقتة والحملات والكوبونات. حُفظت التغييرات في `work/ar-localization`، الالتزام [b43294eb](https://github.com/7eaur/linksoft/commit/b43294eb008a15800a249ca4953dfc2908455122). أساسها كتالوج R24 المحفوظ في `d96381f6`، مع إبقاء بيانات المنتجات والصور السابقة. جميع تشغيلات البيانات والفحص لهذه الدفعة محلية معزولة، والفرع المنشور وقاعدة الإنتاج خارجها.
- أضاف `project/project/database/seeders/UpdateCardMarketingSeeder.php` حملة رئيسية وفق سلوك النظام الأصلي الذي يقرأ أول Campaign، مع 8 عروض على فئات من ببجي وفري فاير وتيك توك وبيجو ونتفلكس وأمازون وبلايستيشن وWindows 11. الخصومات 10–25% ومبالغ 1 أو 2 USD، والحدود من 15 إلى 50 عملية في عداد الحملة. تحفظ بيانات السعر الأصلي والحملة في حقول النموذج المعتادة. يحفظ معاملةً بقفل الإعدادات، ويشترط USD ومنتجات الكتالوج، ويستبقي الحملة المخصصة إن وجدت، ولا يعيد تفعيل فئة معطلة أو عرض منتهٍ عند إعادة البذر.
- أضاف 7 كوبونات بالمعرفات `DEMO10` و`GAMES15` و`CARDS02` و`NEXT20` و`PAST10` و`PAUSED5` و`LIMIT01`. الأول عام بنسبة10%، والثاني للألعاب بنسبة15%، والثالث للبطاقات بقيمة2USD. بقية الحالات قادم ومنتهٍ وموقوف ومستنفد لإظهار الحالات. لكل كود قائمة منتجات وتواريخ وحد استخدام. إعادة التشغيل تحفظ التواريخ والتحرير والاستخدام وتتجنب التكرار وتجديد المدة.
- تُعبأ حقول عنوان قسم الحملة وعبارته ووصفه بالعربية والإنجليزية للقالبين عند إنشاء الحملة أول مرة. يُتجاوز نطاق لغة الواجهة عند حفظ ContentDetails بلغات محددة حتى تتحدث السجلات الأصلية دون تكرارها. تُحفظ بقية الوسائط والحقول، وتُمسح مفاتيح محتوى اللغة.
- صحح `project/project/app/Models/Coupon.php` ترتيب أهلية المنتج عبر `appliesTo()` وحساب الخصم عبر `discountFor()`. يجب أن تشمل قائمة الكوبون كل منتجات الطلب. يعاد بناء الإجمالي قبل الكوبون السابق عند التبديل، وتحد القيمة بالإجمالي وتقرب لمنزلتين.
- يستعمل `project/project/app/Http/Controllers/Api/CouponController.php` و`project/project/app/Http/Controllers/Frontend/TopUpController.php` المنطق نفسه. ويختبر معالج الموقع وجود الطلب قبل قراءة الكوبون السابق لمنع خطأ خادم. مسارات الطلبات وحقول الاستجابة محفوظة.
- صحح `project/project/app/Console/Commands/CampaignCheck.php` حد العروض عند بلوغ العداد الحد بالضبط، مع قراءة الحد الجديد من campaign_data عند التفعيل الأول. وأصبح يمسح كاش أقل سعر بطاقة عند تحديث الخصم أو إرجاع السعر الأصلي. أضاف `project/project/database/seeders/UpdateCardDemoSeeder.php` مسح كاش قائمة العملات بعد ضبط الدولار.
- أضاف `project/project/tests/Feature/UpdateCardMarketingSeederTest.php` عشرة اختبارات و73 تحققًا. تغطي البذر مرتين وحفظ تحرير الإدارة والتواريخ وعدد ترجمات الحملة، وإرجاع السعر الأصلي وكاشه عند انتهاء الحملة، وحد البيع، والخصم الثابت والنسبة وتبديل الكوبون، ومنع الإجمالي السالب، والسلة ذات منتج غير مؤهل، وطلب غير موجود، وحالات الكوبون، وAPI عبر Sanctum، وعرض الحملة باللغتين والقالبين. نجحت الحزمة الكاملة 35 اختبارًا و3,369 تحققًا على PHP 8.2.32 وMariaDB، مع PHP lint وdiff check.
- شُغلت بذرة الكتالوج ثم بذرة التسويق مرتين ثم `app:campaign-check` على قاعدة محلية، وتأكدت حملة واحدة و3 فئات بطاقات و5 فئات شحن في العرض و7 كوبونات. فحص الانتهاء مؤيد بتقديم الساعة داخل الاختبارات وتشغيل أمر الحملة. الأصل يحدد هذا الأمر في مجدول Laravel كل دقيقة، ولم يُتحقق من تشغيل مجدول الاستضافة أو يتغير إعدادها. لا إرسال حملات أو بريد أو SMS أو معاملات مالية فعلية.
- أضيف `docs/localization/demo-marketing.md` بجدولي الخصومات والكوبونات وآلية التشغيل والمفاتيح والحدود والتراجع والاختبارات. وأُلحق رابط التقرير الجديد بـ`docs/localization/demo-catalog.md`. تثبيت الاستضافة وتشغيل البيانات الحية يحتاجان مراجعة لاحقة، وبذرة التسويق منفصلة عن بدء التطبيق والترحيلات التلقائية.

## R26 — نشر كتالوج المعاينة ومخزون البطاقات وحساب الإدارة

- فوّض صاحب المشروع إضافة مخزون بطاقات للتجربة وضبط حساب admin بالبيانات التي اختارها ثم النشر. حُفظ الكود في [b405dd91](https://github.com/7eaur/linksoft/commit/b405dd9107583929ea280e091a945f0ced4ccba8) على `work/ar-localization` ثم تقدم `railway-deployment` إلى الالتزام نفسه بتحديث مشروط سريع فوق `f433595a`. شمل النشر دفعات R24 وR25 بالإضافة إلى هذه الدفعة، مع إبقاء مصدر الدراسة الهندسية المثبت وسجلاتها.
- أضيف `project/project/database/seeders/UpdateCardDemoStockSeeder.php` بمخزون 95 كودًا، خمسة لكل فئة بطاقة من 19 فئة. البادئة DEMO-ONLY تبين طبيعة التجربة. إعادة التشغيل تتحقق من الأكواد الموجودة والمسلّمة في تفاصيل الطلبات حتى لا تصدر كودًا مستهلكًا ثانية.
- أضيف `project/project/database/seeders/UpdateCardDemoAdminSeeder.php` لتهيئة حساب admin نشط بصلاحية إدارة كاملة من تجزئة bcrypt بيئية. يعاد استعمال الحساب الموجود مع إبقاء بيانات اتصاله والحسابات الأخرى. لا كلمات مرور أو تجزئات حسابات في Git. اختبرت المصادقة الفعلية بعد النشر بالبيانات التي حددها صاحب المشروع.
- صحح `project/project/app/Jobs/CodeSendBuyer.php` تحديد category_id أثناء تحميل البطاقة لتحديث عداد المبيعات، ما يمنع التسجيل العرضي لنطاق استعلام يختزل الحقول ويعطل العلاقات في العملية نفسها. نجحت تجربة شراء وتسليم وإعادة بذر بعد الإصلاح.
- أضيف `railway/demo-setup.sh` واستُدعي بعد ترحيلات التعريب في `railway/start.sh`. يحفظ تفريغًا منطقيًا خاصًا قبل تغيير قاعدة موجودة، وينسخ الصور الجديدة إلى Volume دون استبدال الموجود، ويشغل البذور الأربع وفحص الحملة، ثم يحفظ علامة نجاح لمرة واحدة. فشل النسخ الاحتياطي يمنع التنفيذ. أعيد اختبار استعادة التفريغ وصلاحيات الملف والمجلد وتجاوز إعادة التعبئة.
- أضيف `railway/campaign-worker.sh` لعمل فحص انتهاء الحملة فقط كل نحو دقيقة، وتحديث Dockerfile لنسخ ملفات التشغيل. ضُبطت متغيرات الإصدار والتجزئة والعامل وطابور sync مباشرة في الخدمة المعنية قبل النشر دون إظهار القيم السرية. عند إعادة التشغيل لا تُعبأ المخزونات من جديد ولا يعاد ضبط حساب الإدارة بعد علامة النجاح.
- أضيف `project/project/tests/Feature/UpdateCardDemoStockTest.php` بأربع حالات و28 تحققًا للمخزون والتكرار، وشراء محلي عبر مسار المحفظة وتسليم كودين، والنقص، ومنع إعادة إصدار المستعمل، ودخول الإدارة. نجحت الحزمة الكاملة 39 اختبارًا و3,397 تحققًا على PHP 8.2.32 وMariaDB. نجحت اختبارات shell لتوقف التنفيذ عند فشل النسخ والاستعادة ونسخ الصور وإعداد مرة واحدة وأول دورة للعامل، مع lint وdiff check.
- نشر Railway `0a9831da-1bb9-4535-8be7-3f2afb915bba` ناجح عند `2026-11-30T00:40:04.694Z`، الموافق 03:40:04 بتوقيت عدن في 30 نوفمبر. أكد سجل التشغيل النسخ الاحتياطي ثم 95 كودًا متاحًا، وحساب admin نشطًا، وUSD، و7 كوبونات، وعلامة إصدار محفوظة. ظهر نجاح دورتين لفحص الحملات في 00:40:02 و00:41:03 UTC.
- أثبت التحقق الحي استجابة الصحة ودخول الإدارة وجدول البطاقات وتحميل الصور العشرين وتطابق بصماتها، ومحتوى الحملة بالعربية والإنجليزية واتجاهيهما. لا شراء أو إرسال رسائل اختبار على الإنتاج. أكواد البطاقات بيانات تجربة دون صلاحية استرداد خارجية. مرجع التنفيذ والاختبارات والنشر `docs/localization/demo-stock-release.md`.


## R27 — استكمال خريطة اعتماديات الواجهات والتحقق من تقدم المهام

- استُؤنف التحليل بتفويض صاحب المشروع مع حفظ طريقة v2.0 الحالية وجميع سجلات الأدوار. لقطة T2 الجديدة تتضمن 10 ملفات PARTIAL ومراجع تحليل CSV في c3b7be2c، وT4 حفظ عقود دورة الأكواد في 9b43a34a، وT5 حفظ مطابقة 433 قالبًا في f3c1408a. أُثبت تشغيل T5 المجدول المسند إلى دورة 03:48 UTC بربط سجل نتيجته بالالتزام f3c1408a. لا يُعمم نجاح هذه الدورة على جميع التشغيلات أو اكتمال المشروع.
- حُجز T3 بتحديث فرع مشروط في 4eda0a1a قبل دفعة الاستكمال، ثم قُرئت اعتمادات الوحدة السابقة لتجنب تكرارها. التشغيل T3-20261130T034521Z-reverse يقرأ مصدر d166a513988abce8b705de057665f63a3fe04e70. بقيت الكتابة توثيقًا على docs/change-history.
- أضيف docs/06-components/frontend/card-code-reverse-impact.md بعقود التهيئة واللغة ومصفوفة الأثر والحدود. مسح نصي لكل 433 قالبًا أثبت 11 ملف include لمكون التأكيد و130 extends لتخطيط الإدارة، و28 ملفًا بمعرفات الفلتر، و55 ملف markup رفع، و48 ملف تحميل أو تهيئة للمكتبة، و14 موضع إدراج CSS اللغوي. النتائج محفوظة في machine/T3/code-shared-consumers.csv وJSON مع الأنماط والعدادات، 483 موضعًا حرفيًا عبر الفئات المذكورة.
- تحقق من وجود hs-file-attach.min.js ومن ترويسة 3.0.0 ورخصته وحقول الإدماج، دون ادعاء تحليل مكتبة الطرف الثالث بالكامل. قارن تحميله وتهيئته في profile/card-create بسلسلة شاشة الأكواد التي تعتمد listener محليًا لاسم الملف. استُكمل T3-F008 بالدليل، مع إبقاء التحقق التشغيلي والبصري غير منفذ.
- رُبط كاتبا اللغة routes/web.php:47–53 وFrontendController:383–404 مع Language middleware وأولوية الكوكي/الجلسة واللغة الافتراضية والقارئ في layout. حُدد ترتيب web في Kernel وأثر إعادة كتابة rtl لكل طلب، وDDL حقلي admin_prefix/date_time_format بالقراءة الهيكلية فقط.
- أضيف machine/T3/view-reference-edges.csv وview-reference-unresolved.csv وview-reference-graph.json. استخراج extends/include/includeIf الحرفي حل 311 إحالة بين 187 مستهلكًا و55 ملف هدف. بقي مرجعان قديمان لقالبين غير متتبعين، وأضيف T3-F014 لتتبع استعمالهما دون ادعاء عطل حي.
- حدّث manifest/backlog T3 في 187 صفًا بربط معرفات القوالب المستهدفة الموجودة بالفعل. أصبح 191 صفًا من433 يحمل تبعيات و242 بلا ربط مكتمل. طابقت بصمات20 دليلًا سابقًا مع blobs المصدر، وحولتها إلى روابط source SHA/path/line في السجلين. لا تتغير حالات PENDING/PARTIAL بسبب جرد حرفي.
- حُفظت التقارير وfindings/handoffs والسجل ونقطة الاستئناف وصف T3 في queue مع تحرير lease. يبقى مقام الواجهات433، و25 PARTIAL و408 PENDING؛ لا اعتبار هذه النسب اكتمالًا دلاليًا. التالي admin/card/create.blade.php ضمن CARDS-CATALOG المستقل، ويظل admin/blog_category/create في المتبقي.
- تحققت آليًا من قابلية قراءة CSV وفرادات433 ID وتوافق الملفات المشار إليها وعدد483 صف مرجعي ومطابقة روابط source SHA مع Git، ونجح diff check. لا متصفح ولا تعديل تطبيق أو قاعدة بيانات أو استضافة، ولا تغيير مستوى نموذج المنصة.

- تصحيح مسارات الإحالة النسبية الجديدة داخل state/T3/run-log.md بحسب عمق مجلده، مع إبقاء إحالات الدليل والتقرير متوافقة. دفعة التحليل محفوظة في [f556fee8](https://github.com/7eaur/linksoft/commit/f556fee871c24a350fed03886ee9b5399fed85a2).

## R28 — إلغاء نظام المهام المجدولة والاستكمال المباشر للتحليل

- التاريخ: 2026-12-01 UTC. المنفذ: ChatGPT بطلب صريح من صاحب المشروع. الفرع المستهدف `docs/change-history`؛ الأب المراجع `2793c80602276781a5e59ddff903e77181612810`. المرجع البرمجي باقٍ `d166a513988abce8b705de057665f63a3fe04e70`؛ لا تعميم على منشور أحدث. هذا المدخل جزء من commit الدفعة؛ يحسم Git SHA والفرق والأسطر دون إحالة ذاتية دائرية.
- العمليات خارج Git: أعادت خدمة Automations نجاح تعطيل كل من T1/T2/T3/T4/T5 بالمعرفات السابقة؛ `is_enabled=false` للخمس بتاريخ اليوم. لا تتيح الأدوات حذف سجل المهمة نهائيًا؛ محاولة فتح صفحة ChatGPT Tasks وصلت صفحة تسجيل الدخول، فلم نحذف سجلاتها ولم نطلب بيانات دخول ولم ندع الحذف. لا تعديل Railway/DB أو نشر.
- قبل: تعليمات تشغيل بخمس ملكيات وlease/checkpoints وطابور وتسليمات وملفات تكليف وجدولة. بعد: مساعد واحد يحلل وحدة مترابطة ثم يحفظ أدلتها وتقدمها مباشرة؛ لا حجز أو جدولة أو توزيع أدوار. تحديث `AGENTS.md` و`PROTOCOL.md` مع الاحتفاظ بقواعد الأدلة والأمان والقبول؛ `ANALYSIS-PROGRESS.md` المرجع الوحيد للحالة والتالي؛ `TASK-BOARD.md` إحالة إليه. تحديث `REGISTRY-MAP.md` و`SKILL.md` و`docs/README.md` لإزالة متطلبات التشغيل السابقة.
- حذف16 ملفًا تشغيليًا: RUNBOOK وRESUME-PROTOCOL وSTATE-SCHEMA وTEAM-WORKFLOW وEVIDENCE-PIPELINE، ملفات تكليف المهام الخمسة، checkpoint للمهام الخمس، وteam/queue.json. أزيلت التعليمات المنسوخة بدل إبقائها واجبة التنفيذ. معرفات T1–T5 السابقة محفوظة للربط التاريخي فقط.
- نقل35 ملف دليل فعلي من state/results/team إلى `docs/15-history/study-evidence`، بما فيها backlog/findings/proposals/handoffs/run-log وتقارير النتائج وحدود الوحدات. تحفظ `stop-points.json` آخر مواضع العمل والعدادات وحالة قبول الوحدات دون حجز تشغيلي أو مواعيد. حافظنا على manifest والفهارس والتقارير والمكونات وكل أقسام01–17 والسجلات المركزية ومحتوى التعريب.
- أعيد توجيه روابط Markdown الداخلية بحسب موضع المصدر والهدف الجديد، وأشير إلى إلغاء التعليمات التشغيلية في الأدلة التاريخية. ظهرت3 إحالات قديمة خاطئة عند فحص النقل وصُححت إلى تقارير API ودورة الأكواد، ثم نجح فحص عدم إدخال روابط مفقودة إضافية. لم يُمسح تاريخ CHANGELOG؛ النصوص والمسارات المذكورة فيه تاريخية.
- تسوية توثيقية: تتضمن الأدلة المحفوظة إضافة T2 بتاريخ30نوفمبر11:15UTC لتتبع Reader/Sheet/TransactionManager/DbTransactionHandler، وإضافة T5 بتاريخ09:48UTC لمصفوفة9 آثار (8 تمت مطابقتها باستقلال)، وهما لاحقتان لآخر مدخل R27. حُفظتا وربطتا بالتقدم الحالي دون نسبهما إلى تنفيذ اليوم أو الادعاء باختبارات تشغيلية.
- التحليل الجديد M02 في `docs/07-scenarios/business/card-stock-delivery.md`: تتبع من إدارة المخزون وCSV إلى dispatch في MakeOrder وCodeSendBuyer وOrderDetail ومخرجات API. شرح جميع دوال العامل constructor/handle/addedSellList وكتله ومدخلاته ومخرجاته وحالات stock_short وحفظ النسخة قبل حذف الأكواد وآثار sell_count. قراءة بقية الملفات محدودة بالأسطر المبينة، لا ادعاء دراسة كاملة لها.
- أضيف فاحص مصدر قابل للإعادة `docs/13-testing/checks/card_stock_source.py` وبيانات `machine/manual/card-stock-consumers.json` و`inspected-source.json`. الجرد الحرفي لـ305 ملفات PHP تحت app أعطى16 موضعًا في10 ملفات؛ نجحت7 assertions مصدرية. ليست اختبارات Laravel أو DB أو AST أو حصرًا للنداءات الديناميكية.
- رُبطت4 ملاحظات M02-I01…04 في KNOWN-ISSUES: إعادة تشغيل التسليم واستبدال snapshot، عدم ظهور قفل/معاملة داخل العامل، الخدمة المفقودة، وإعادة استيراد رمز محذوف بعد التسليم. مخاطر مصدرية للتحقق، لا إثبات أعطال حية أو إصلاح تطبيق. صُححت ملاحظة عقد CSV القديمة بإحالتها إلى تحليل Reader/transaction المحفوظ لاحقًا. حدثت فهارس الملفات والسيناريوهات وMASTER-INDEX وTEST-MATRIX وCOVERAGE وIMPACT-MATRIX وتبعيات CSV.
- التحقق: نجح فاحص المصدر7/7 وفحص تفرد IDs ومسارات وثائق manifest، وحفظ كل الأدلة المنقولة وإزالة الملفات التشغيلية، وعدم إدخال روابط Markdown مفقودة، وgit diff --check بعد تصحيح سطر فارغ. فشل فاحص التحقق الأول في افتراض اسم عمود CSV موحد، وصُحح ليقرأ item_id أوid بحسب الملف؛ لا تغيير للأرقام بسبب خطأ الفاحص. PHP غير مثبت بأمر php في البيئة، لذلك لا تشغيل PHP/DB/CSV/queue/HTTP أو اختبار بصري لهذه الدفعة.
- الأثر: توثيق فقط؛ لا تغيير مصدر التطبيق أو بيانات أو API أو تصميم أو نشر. لا حذف للأدلة السابقة. التراجع عبر عكس commit التوثيق عند الحاجة، مع إبقاء المهام متوقفة ما لم يأمر صاحب المشروع بخلاف ذلك. التالي محدد في ANALYSIS-PROGRESS: اختبارات مخزون معزولة، ثم إنشاء الكتالوج والطلبات وبقية الوحدات بالتتابع.

- محاولة حفظ خارجية: نجح commit المحلي، وفشل git push لعدم وجود اعتماد Git HTTPS في البيئة (`could not read Username`). استُخدم موصل GitHub المتصل لحفظ نفس شجرة التعديلات بتحديث مشروط؛ نجاحه يُحسم من نتيجة ref بعد التنفيذ. لم تُطبع أو تطلب مفاتيح.

## GOV-01 — توحيد معمارية التوثيق والاستئناف
- 2026-12-01؛ حفظ التأسيس [19a12103](https://github.com/7eaur/linksoft/commit/19a12103d7abaa097e2ec0ac8f640592f5aaee4f). ترحيل 578 صفًا تاريخيًا و5 أدلة مباشرة إلى 583 سجلًا، 172 PARTIAL و411 PENDING. لا ادعاء تغطية كاملة. 551 alias فريدًا؛ لا تصادم ID/alias ولا اعتماديات canonical مفقودة. 33 سجلًا يحمل مراجع قديمة غير محلولة و583 حالة اعتماديات UNKNOWN.
- إعادة قراءة الأجزاء الـ16 من Git والتحقق من تفرد المعرفات؛ اكتشاف وتصحيح أربعة مسارات وثائق نطاق منقولة إلى الأرشيف. إضافة فاحص Python للتحقق الهيكلي دون تشغيل التطبيق، لا ادعاء تشغيل الفاحص نفسه في هذه الدفعة. تحديث الحوكمة والقوالب ومراجع بدء العمل، والحفاظ على الأدلة الأصلية.
- فرق المصدر 5 commits و48 ملفًا؛ أول مراجعة لتغيير CodeSendBuyer وseeder/اختبارات المخزون. لا إصلاح أو تغيير للكود أو قاعدة البيانات أو الاستضافة. التالي في ANALYSIS-STATE.json.

## GOV-02 — توسيع معيار القبول الوظيفي والبصري وقاعدة البيانات
- طلب صاحب المشروع: فحص كل ميزة وتصميم وواجهة وRTL/LTR ودور ورحلة وخيار إداري وإعداد وجدول وحقل. تم تثبيت معيار COMPREHENSIVE-AUDIT وربطه بالخطة والقوالب والاستئناف دون تغيير الوحدة A02 أو next_action ID. لا مهمة جديدة أو سجل حالة موازٍ.
- أدلة أولية من نسخة النشر b405dd9107583929ea280e091a945f0ced4ccba8: مسارات الموقع والإدارة وAPI، guards، خيارات إدارة الصفحات والقوائم والمحتوى والثيم واللغة، وجرد مجلد المهاجرات (60 ملفًا، لا عدد جداول). أضيفت الأدلة إلى FEATURES/ROLES/TABLES؛ ليست صفوفًا مكتملة أو اختبارات وظيفية/بصرية. لا تغيير التطبيق أو DB أو Railway أو نشر. لا تشغيل متصفح أو PHP.

## A02-N01 — تحليل مسار إتمام الدفع وتسليم البطاقات على النسخة الحالية
- 2026-12-01؛ المصدر b405dd9107583929ea280e091a945f0ced4ccba8، فرع التوثيق قبل الدفعة 68c5fd1bfaf39026f7d4d814cd50b02546e17fdc. مراجعة فرق العامل والبذر والاختبارات، Web/API/BasicService والإدارة وعرض العميل، ومراجعة مصدرية أولية لقالب تفاصيل طلب البطاقة. لا إعادة جرد M02.
- تحديث سجل المشكلات القائم Q03/M02/D06 وإضافة A02-P01/P02 وA02-UI01/UI02 دون إصلاح. تحديث السيناريو والأثر والقواعد والبيانات ومصفوفة الاختبارات. السجل: 10 ملفات جديدة و7 سجلات ملفات محدّثة، وصفحة ومساران محدّثان، جميعها PARTIAL. لم يُشغل PHP أو DB أو browser أو queue. 
- فحص اتساق السجلات ومسارات الوثائق عبر الموصل؛ لا ادعاء تشغيل فاحص Python نفسه. التالي A02-N02، لا تعديل التطبيق أو الاستضافة.

## A02-N02 — وظائف وواجهات الدفع وعرض طلبات البطاقة
- 2026-12-01؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ رأس التوثيق السابق 5738497d528abb56fd6609782cae6e6ded908f17. توثيق 4 قوالب جديدة (2 checkout و2 dashboard)، pagination و3 أغلفة و3 قوالب مخزون مطابقة الأدلة؛ شرح الميزات والرحلة والإعدادات وعقود القسيمة والعملة واللغة. استخراج 33 مفتاحًا حرفيًا ومطابقتها 33/33 في القاموسين؛ لا تشغيل.
- تحديث A02-UI02 وإضافة A02-UI03..06 مع فصل مخاطر المصدر عن الفحص المرئي. السجل +6 ملفات، 5 قوالب انتقلت من PENDING إلى PARTIAL، تحديث 11 قالبًا إجمالًا. لا تغيير كود أو DB أو نشر. فحص اتساق السجل ومراجع الدفعة عبر الموصل؛ Python validator نفسه لم يشغّل. التالي A02-N03.

## A02-N03 — قائمة الإدارة وDDL البطاقات
- 2026-12-01؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ رأس التوثيق c3f8ff5a67c09b5aa02564f8e77a38fa18312b4d. توثيق القائمة والإحصاءات والبحث والحقول والـmodal والأعمدة والصلاحيات، 6 تعريفات route، حسم فلاتر Nightfall، مقارنة CREATE/ALTER الأصلي لـ3 جداول و39 عمودًا مع migration.
- تحديث A02-UI02/UI05/UI06 وD06/D07/D09، إضافة A02-UI07/UI08. إضافة 39 سجل COLUMN و6 endpoint وسجل SQL واحد، وتحديث القوالب والجداول والمتحكم. لا إصلاح أو اختبار تطبيق. التحقق من القواميس 39 مفتاحًا، والاتساق السجلي عبر الموصل؛ Python نفسه غير منفذ. A02 يبقى جزئيًا، التالي A03-N01.

## A03-N01 — إدارة الكتالوج
- 2026-12-01 UTC؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ parent 351edcf903f4230d2b1381db2e5d86b351c21b8a. استكمال 2 متحكمين و3 FormRequests و8 قوالب و19 تعريف route، مطابقة blob نموذجين، توثيق الحقول والعقود والأثر. تحديث SCOPE:CARDS-CATALOG؛ إضافة A03-C01..06 وA03-UI01..03. السجل +5 ملفات و19 endpoint و8 views محدثة؛ PARTIAL.
- تحقق جزئي من حقول السجلات المعدلة وIDs/aliases وعدم تكرار الاعتماديات وSHA ونطاق ملفات docs والحالة JSON؛ حد أدوات الموصل منع بوابة التحقق الشاملة، Python validator غير منفذ. يلزم تشغيله والتحقق من المراجع الكاملة في الاستئناف. لا PHP/DB/browser أو إصلاح أو نشر. التالي A03-N02.

## A03-N02 — خدمات البطاقات
- 2026-12-02 UTC؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ parent 4184290d4566ea56b815133668910785d627e9de. استكمال المتحكم وFormRequest والنموذج وscope وimport/export وعينة CSV و3 قوالب و12 تعريف route؛ 7 ملاحظات جديدة A03-S01..05/A03-SUI01..02؛ تحديث نطاق الكتالوج دون تغيير التطبيق.
- بوابة الجودة: قبل التعديل تحقق مكافئ لسجل الفرع كاملاً (17 جزءًا، 669 سجلًا، 0 خطأ، 33 تحذيرًا لمراجع غير محسومة) وفق قواعد validate_docs.py عبر الموصل؛ بعد التعديل تحقق دلتا الأجزاء الأربعة (191 سجلًا) وIDs/aliases/هوية/حقول/SHA/نطاق docs؛ لم يُشغل Python نفسه، ولا إعادة تحقق كاملة بعد الدمج ضمن هذه العملية. +18 سجلاً، 5 سجلًا محدثًا. لا PHP/DB/browser/CSV حي. البحث العكسي عن lowPriceData_ تعذر عبر الموصل؛ الفجوة محفوظة. التالي A03-N03.

## A03-N03 — إدارة TopUp
- 2026-12-02 UTC؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ parent 0c50e5623fa95ac38cde40a120fb31f9e5459375. توثيق 2 متحكمين و2 FormRequests ونموذجين وCSV import/export/sample و11 قالبًا و22 تعريف route. عقد الحقول الديناميكية ومستهلك WEB/API، الفرق عن Card، 5 ملاحظات A03-T01..03/TUI01..02 وتوسيع المشكلات المشتركة بلا تكرار.
- تحقق مكافئ كامل قبل التعديل: 687 سجلًا، 17 جزءًا، 0 خطأ، 33 تحذيرًا. تحقق دلتا الأجزاء الثلاثة (216 سجلًا)، +29 و13 محدثة؛ Python validator نفسه غير منفذ. بعد الحفظ أعد الفحص الكامل. لا تشغيل PHP/DB/browser/CSV أو تكامل مزود. التالي A03-N04.

## A03-N04 — مستهلكو الكتالوج
- 2026-12-02 UTC؛ source b405dd9107583929ea280e091a945f0ced4ccba8؛ parent a5e0af556895f8365d63be4c936c4250efe5e3cb. 9 ملفات PHP consumers/helper/trait (نطاق القراءة)، 23 قالبًا، 17 تعريف route (10 API و7 Web)، 9 ملاحظات A03-W01..09. مقارنة visibility/cache/live count/price/fields/campaign. 
- تحقق دلتا 7 أجزاء (465 سجلًا)، 0 أخطاء، +12 و38 محدثة. آخر فحص شامل سابق 716/0/33؛ الفحص الكامل بعد الحفظ منفصل؛ Python validator نفسه غير منفذ. لا تشغيل أو screenshots. شجرة recursive truncated، حصر cache/macros/CSS/JS/DDL متبقٍ. التالي A03-N05.

## A03-N05 — 2026-12-01 UTC — تحليل فقط
الأب 6fc95dbc09f2bb543a0336316d2fd0c8ae1fc36f؛ المصدر b405dd9107583929ea280e091a945f0ced4ccba8 ثابت بعد مقارنة ref railway-deployment. تحليل lifecycle/worker/admin UI/Owl وDDL ستة جداول (102 أعمدة)؛ campaign-lifecycle.md وتوسعة TABLES/storefront-catalog/KNOWN-ISSUES، تحديث registry وANALYSIS-STATE إلى A03-N06. بوابة الحفظ: تحقق مكافئ لجميع أجزاء السجل وشجرة docs قبل تحريك الفرع؛ validate_docs.py غير منفذ حرفيًا (لا checkout محلي موثوق عبر الموصل)، لا PHP/DB/HTTP/browser. لا تغييرات تطبيق أو نشر أو أسرار. التراجع عبر revert للالتزام فقط.

## A03-N06 — تحليل فقط
الأب 8f9b440826b7d5002b4c3ac2a3aa9b344cb50cff؛ المصدر b405dd9107583929ea280e091a945f0ced4ccba8 ثابت. writer offered_sell ومسارات الدفع والكاش، سلسلة assets وdocx وعقدا campaign، migrations اللغة/seeders؛ خمس مشكلات جديدة وتوسعة IDs قائمة، registry وstate إلى A03-N07. بوابة الحفظ: تحقق مكافئ لقواعد validate_docs.py على جميع أجزاء السجل وشجرة docs قبل تحريك HEAD؛ Python الأصلي غير منفذ، ولا runtime/DB/browser. بحث code search غير موثوق؛ الحصر العالمي مؤجل صراحة. لا تعديل تطبيق أو نشر. التراجع عبر revert الالتزام فقط.

## A03-N07 — تحليل فقط
الأب d9af97381d4c06d7fd6e9a8c438cb35ffc0167f4؛ المصدر b405dd9107583929ea280e091a945f0ced4ccba8 ثابت. توثيق التقييمات/حذف TopUp وحراس الوصول وcache/settings، مصفوفة اختبار 48 توليفة صفحات و12 مكونًا غير منفذة، سجل مشكلتين جديدتين وتوسعة S03/Q02/D06 ومشكلات سابقة، تحديث السجل وحالة A04-N01 مع إبقاء A03 جزئية وبواقيها مثبتة. تحقق مكافئ لقواعد validate_docs.py على شجرة docs وجميع أجزاء السجل قبل تحريك HEAD؛ لا checkout محلي/تنفيذ Python الأصلي، لا PHP/DB/browser. لا تعديل التطبيق أو نشر. التراجع عبر revert الالتزام فقط.

## A04-N01 — إنشاء الطلب والسلة وبدء الدفع
2026-12-01 UTC | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent d11eac074e7d32dcfb07871a3ea9b21dfbb671fc. 9 ملفات مصدرية؛ [عقد الدورة](07-scenarios/business/order-creation-payment.md)؛ A04-O01..04 وتحديث D06/A02-P01/A02-UI02، الاختبارات وregistry والحالة. تحقق جزئي مكافئ للملفات المعدلة: JSON/IDs والهوية والمراجع المباشرة والحالة؛ لم يشغل validate_docs.py من checkout أو يفحص جميع registry/links، ولا PHP/DB/browser. لا تعديل تطبيق أو نشر. A04 PARTIAL.

## A04-N02 — تأكيد الدفع وطلبات TopUp
2026-12-01 UTC | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 6e386ebf29d44b35eb4802355404fdb8707b9a75. [مرجع الدفعة](07-scenarios/business/order-payment-confirmation.md)؛ تحليل validation/Deposit/BasicService/WEB/API/manual/admin TopUp/MyOrder؛ 4 IDs جديدة وتحديث المشكلات المتقاطعة. تحديث registry والعقود والأمان والاختبارات والحالة. تحقق برمجي جزئي من ملفات registry المعدلة وIDs/semantic identities ومراجع الدفعة وstate؛ لم يشغل validate_docs.py من checkout ولم يفحص كل registry/links. لا تطبيق/DB/نشر. A04 PARTIAL.

## A04-N03 — واجهات الطلبات والسلة والدفع
2026-12-01 UTC | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent a1d8fc1a314bb4437494f257cca145e004db09d0. [مرجع الواجهات](05-pages/order-topup-cart-payment.md)؛ 14 قالبًا + sidebar، OrderController، جرد payment/mobile، مطابقة مسارات registry، 5 IDs جديدة وتحديث المشكلات. تحقق جزئي من JSON/IDs/route identities والاعتمادات الجديدة وstate؛ المراجع القديمة خارج الأجزاء المقروءة محفوظة وغير محققة بالكامل؛ validate_docs.py لم يشغل من checkout ولا جميع links/registry. لا تطبيق/DB/نشر؛ A04 PARTIAL.

## A04-N04 — قوالب بوابات الدفع
2026-12-01 UTC | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 13907217fae8256e955f906d1d1fcfb8fafad933. [دليل القوالب](05-pages/payment-gateway-views.md)؛ قراءة 22 قالبًا و19 محولًا (نطاق prepareData)، 4 IDs جديدة وتحديث A04-O09/A02-UI02/D06. تحقق جزئي JSON/IDs/identity/مراجع الاعتماد الجديدة/state؛ validate_docs.py الكامل غير منفذ، ولا تشغيل تطبيق. A04 PARTIAL؛ next A05.

## A05-N01 — جاهزية الشحن والمزودين
2026-12-02 | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent d86d4a0d5e0d67fb19a74f5af77d03e965d653b4. [التحليل](10-integrations/topup-provider-readiness.md)؛ جرد app subtree 305 PHP و6 jobs و5 commands، مراجعة مسار الدفع والتنفيذ وinstant_delivery والكتالوج/API، 3 IDs جديدة؛ لا مزود حقيقي مثبت في النطاق. تحقق جزئي من JSON/IDs/route identities والاعتمادات الجديدة/state؛ validate_docs.py الكامل غير منفذ. A05 PARTIAL، next A05-N02. لا تعديل التطبيق أو DB أو النشر.

## A05-N02 — مسح المصدر وتصميم متعدد المزودين
2026-12-02 | source b405dd9107583929ea280e091a945f0ced4ccba8 | parent 207544cd0ae446ceb9fb5d2ba6fa23b18c7bed42. [مسح المصدر](10-integrations/topup-provider-source-scan.md) و[التصور](16-proposals/multi-provider-topup-architecture.md). قراءة ومسح موجّه 66 ملفًا (46/305 app PHP، 8 routes، 7 config، 5 migrations)، 1 ID جديد A05-P04 وتحديث P01..P03. Git DNS غير متاح؛ تحقق جزئي JSON/IDs/identity/الاعتماديات/state، validate_docs.py لم يشغل. المقترح ليس تنفيذًا. A05 PARTIAL، التالي A05-N03 مسح المتبقي قبل A06.

## A05-N03 — توسعة Http والتحقق من التراجع
2026-12-02 | parent db12d1654e39f3676f6dddc6c3fe75d6fc57e791 | source pinned b405dd9107583929ea280e091a945f0ced4ccba8؛ deployment head c8e78e8736f8b20951e4966ac7f960042971a107 له الشجرة نفسها، net diff صفر. 36 controller scan إضافي؛ cumulative 82/305 app، Http 41/128. توثيق المستهلكين وامتداد A05-P01/P02. [مسح المصدر](10-integrations/topup-provider-source-scan.md). فحص JSON/IDs والاعتماديات الجديدة/STATE محدود؛ validator Python غير منفذ. لا تطبيق/DB/نشر.


## A05-N04 — توسعة Http وفرق الهوية
2026-12-01 UTC | parent 3d8db7fd20898085ba602faf88755d361716f729 | source pinned b405dd9107583929ea280e091a945f0ced4ccba8؛ observed 44decf75a9e186755a972a682f64c75fbbbd57df (فرق 9 ملفات). [مسح المصدر](10-integrations/topup-provider-source-scan.md) و[فرق المصدر](14-audit/SOURCE-DELTA.md). 24 controller إضافي، 106/305 app، Http 65/128؛ 24 FILE IDs جديدة (21 scan + 3 diff inventory)، 3 أدلة FILE محدثة، 6 سجلات STALE؛ لا مشكلة جديدة مؤكدة. تحقق جزئي مكافئ: JSON للملفات الأربعة المعدلة، تفرد IDs داخلها، الحقول وSHA وCURRENT/target، عدم تكرار مسارات N02/N03، STATE ونطاق المسارات؛ لم يُشغّل validate_docs.py أو تحقق شامل لجميع registry/links/dependencies. لا تعديل تطبيق أو DB أو نشر؛ A05 PARTIAL، next A05-N05.

## A05-N05 — توسعة Http وفرق المستخدمين والهوية
2026-12-02 UTC | parent be16220d1f0035b55eede12b13a9be335c792373 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa. [المسح](10-integrations/topup-provider-source-scan.md)، [الفرق](14-audit/SOURCE-DELTA.md). 12 controller إضافيًا، 118/305 app و77/128 Http؛ 14 FILE IDs جديدة، VIEW واحدة STALE وmigration PARTIAL. A05-D01 فجوة rollback؛ إصلاح UTF-8 مصدر فقط. تحقق JS جزئي لـ291 سجلًا في الملفين المعدلين: JSON/required fields/IDs/identity/SHA/CURRENT/STATE وعدم تكرار قائمة N02..N04، لا أخطاء في هذه الفحوص؛ لم ينفذ validator Python أو فحص كامل كل registry/links/dependencies. لا تشغيل تطبيق أو DB أو نشر؛ A05 PARTIAL، next A05-N06.

## A05-N06 — إكمال مسح المتحكمات
2026-12-02 UTC | parent 9d698bfe6696c608d4d6445cae57e5017f2ac75a | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. [المسح](10-integrations/topup-provider-source-scan.md). 19 controller في دفعتين 12+7، cumulative 137/305 app و96/128 Http، 32 Http متبقية؛ 18 FILE IDs جديدة و1 أدلة محدثة. A05-S01 فجوة عقد tracking، اختبار مقترح؛ لا تشغيل. تحقق JS جزئي 209 سجلًا في file-01: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، فرق قائمة المسارات والشجرة وعدم تكرار المسح؛ لا أخطاء ضمن هذه الفحوص؛ validator Python والتحقق الشامل لكل registry/links/dependencies غير منفذين. A05 PARTIAL، next A05-N07؛ لا تعديل تطبيق أو DB أو نشر.

## A05-N07 — إكمال مسح Http الموجّه
2026-12-02 UTC | parent 5f142269272a2bec5657bcef52ee26efae966f5d | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 32 ملفًا في 12+11+9، cumulative 169/305 app و128/128 Http. 20 FILE IDs جديدة و12 أدلة محدثة بلا ازدواج. A05-F01/A05-R01 جديدتان؛ D06/A02 وA03-S02 تحديث نطاق فقط. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 229 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N08. لا تعديل تطبيق أو DB أو نشر.

## A05-N08 — خدمات ترجمة/رسائل/تحقق وعقد FX
2026-12-02 UTC | parent 92a7132a05941c49d8b6b160cc2ab68002b801a6 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 10 خدمات جديدة، 2 FX wrapper rereads خارج المقام؛ cumulative 179/305 app و13/65 Services. 10 FILE IDs جديدة و0 أدلة للخدمات الجديدة (وأدلة FX في السجلات الموجودة عند توفرها). A05-SMS01/02 وA05-L01 جديدة؛ S04/S05 وD06 تحديث نطاق. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 239 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N09؛ لا تعديل التطبيق أو DB أو نشر أو اتصال مزود.

## A05-N09 — دفعة Gateway الأولى
2026-12-02 UTC | parent 3bd7a0296ec44c4dc81fb968e5f135e69fd21710 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 ملفًا، cumulative 191/305 app و25/65 Services؛ 7 FILE IDs جديدة و5 أدلة محدثة. A05-G01..G03 جديدة، D06 تحديث نطاق دفاعي؛ [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 246 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N10؛ لا تعديل تطبيق أو DB أو نشر أو اتصال مالي.

## A05-N10 — دفعة Gateway الثانية
2026-12-02 UTC | parent 78b23cef02130e807c2bd683390e4993cb29fa6c | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 ملفًا، cumulative 203/305 app و37/65 Services؛ 7 FILE IDs جديدة و5 أدلة محدثة. A05-G04..G06 جديدة؛ D06/A05-G03 تحديث نطاق. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 253 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N11؛ لا تعديل تطبيق أو DB أو نشر أو اتصال مالي.

## A05-N11 — دفعة Gateway الثالثة
2026-12-02 UTC | parent 079a91a5e60acd79c632ef537f4dc44f210d400b | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 ملفًا، cumulative 215/305 app و49/65 Services؛ 7 FILE IDs جديدة و5 أدلة محدثة. A05-G07..G09 جديدة؛ A05-G03/G04/G05 وD06 تحديث نطاق. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 260 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N12؛ لا تعديل تطبيق أو DB أو نشر أو اتصال مالي.

## A05-N12 — إكمال Gateway الموجّه
2026-12-02 UTC | parent 4e06277dcd74a961bf441bc205d4e721c220d609 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 9 ملفات، cumulative 224/305 app و58/65 Services و45/45 Gateway؛ 5 FILE IDs جديدة و4 أدلة محدثة. A05-G10 جديدة؛ A05-G03/G04 وD06 تحديث نطاق. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 265 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة الشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N13؛ لا تعديل تطبيق أو DB أو نشر أو اتصال مالي.

## A05-N13 — إكمال Services الموجّه
2026-12-02 UTC | parent e5d942e690ba7fa7f226bef5c84aabf5ccf30069 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Payout ملفات؛ cumulative 231/305 app و65/65 Services. 7 FILE IDs جديدة و0 أدلة محدثة. A05-W01..W03 جديدة؛ A05-G03/G04 وD06 تحديث نطاق. [المسح](10-integrations/topup-provider-source-scan.md). تحقق JS جزئي 272 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة 224 مسارًا صريحًا سابقًا بالشجرة وعدم تكرار scan (لا احتساب المراجع السياقية)؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N14؛ لا تعديل تطبيق أو DB أو نشر أو اتصال مالي.

## A05-N14 — النماذج والتوثيق الوظيفي الموسع
2026-12-02 UTC | parent 802aaf41c55d61af5f557edc6898d1d0aad48d81 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 Models؛ cumulative 243/305 app و16/54 Models. 6 FILE IDs جديدة و6 أدلة محدثة؛ [العقود الوظيفية](04-modules/models/core-admin-content-catalog.md)، [المسح](10-integrations/topup-provider-source-scan.md). وثقت الوظائف والحقول والعلاقات والـevents/scopes والقراء/الكتاب المعروفين والأثر والاختبارات، وارتبطت بالوثائق السابقة. لا مشكلة جديدة مؤكدة؛ لم يُضف ID من فرضية غير مثبتة. توضيح معيار الشمول في COMPREHENSIVE-AUDIT §8 وnext_action. تحقق JS جزئي 278 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT/STATE، مطابقة 231 مسارًا صريحًا سابقًا بالشجرة وعدم تكرار scan؛ صفر أخطاء ضمن هذه الفحوص. لم ينفذ validator Python أو تحقق شامل لكل registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N15؛ لا تعديل تطبيق أو DB أو نشر.

## A05-N15 — النماذج: المحتوى والماليات والإعدادات والإشعارات
2026-12-02 UTC | parent 068ad597e109b06a6646a2424f9f44bd19a63f42 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 Models؛ cumulative 255/305 app و28/54 Models؛ 9 FILE IDs جديدة و3 أدلة محدثة. [عقود النماذج](04-modules/models/content-finance-settings-notifications.md)، [المسح](10-integrations/topup-provider-source-scan.md). A05-M01 فجوة مصدرية مشروطة؛ المراجع السابقة محفوظة. تحقق JS جزئي 287 سجلًا: JSON/required fields/IDs/identity/SHA/CURRENT، صحة مراجع التبعية الجديدة في file-01، مطابقة blobs الاثني عشر للشجرة غير المبتورة وعدم تكرار مسارات جدول المسح؛ صفر أخطاء ضمن هذه الفحوص. لا validator Python أو تحقق شامل لجميع registry/links/dependencies أو اختبار تطبيق. A05 PARTIAL، next A05-N16. لا تعديل تطبيق أو DB أو نشر.

## A05-N16 — النماذج: الطلبات والصفحات والإشعارات والسحب والصلاحيات
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed deployment 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent f8af7085f97c4271bd76755cf9eeb3d9d56a5237. 12 قراءة كاملة منها 10 جديدة و2 سبق احتسابهما N02؛ 265/305 app و38/54 Models. وثق العقود والاستخدامات والحقول والعلاقات والـcasts/scopes/events وأثر التغيير، ومخاطر A05-M02–M05، وتوسيع W02 بلا تكرار. [العقود](04-modules/models/order-page-notification-payout-role.md). لا تعديل مصدر/DB/Railway؛ لا اختبار وظيفي/بصري. تحقق مكافئ جزئي على السجل المعدل: JSON وIDs والحقول والحالات وSHA ومراجع الاعتماديات الجديدة ومطابقة المقام ونقطة الاستئناف؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N17.

## A05-N17 — النماذج: سوق الحسابات والدعم والمعاملات
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent f9b90ec71fc578147ecc3f7d0850580167bdd854. 12 ملفًا جديدًا؛ 277/305 app و50/54 Models. وثقت العقود والوظائف والحقول والعلاقات والـcasts/scopes/events والمستهلكين والأثر؛ A05-M06–M10 ومراجع المخاطر السابقة دون تكرار. [العقود](04-modules/models/marketplace-support-transactions.md). لا تعديل مصدر/DB/Railway أو تشغيل وظيفي/بصري. تحقق جزئي مكافئ: JSON وIDs والحقول والحالات وSHA واعتماديات السجل المعدل والمقام والاستئناف ونطاق الكتابة، validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N18.

## A05-N18 — إكمال النماذج والمزودين والأحداث
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 736df29017453a2d013c51a7c3bda0baf78d4171. 12 ملفًا جديدًا؛ 289/305 app و54/54 Models و5/5 Providers و6/6 Events. جرد 16 ملفًا متبقيًا، وثقت عقود الحساب والتحقق والتتبع والتفويض والبث ومخاطر A05-M11/M12 وتوسيع M08. [العقود](04-modules/models/user-identity-broadcast.md). لا تعديل مصدر/DB/Railway أو تشغيل وظيفي/بصري. تحقق جزئي مكافئ: JSON وIDs والحقول والحالات وSHA واعتماديات السجل المعدل والمقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N19.

## A05-N19 — CSV والتحقق ونطاقات الاستعلام والاستثناءات
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 63bd53d6bb9a6b4b42b931879403df7da646adea. 12 ملفًا ضمن مسح A05 (7 سجلات سابقة تستكمل و5 جديدة)، 301/305 app و4 ملفات متبقية. وثقت عقود الاستيراد والتصدير والـvalidation/scopes/handler والمستهلكين والأثر؛ A05-M13–M16 ومراجع المشاكل السابقة. [العقود](04-modules/controllers/import-export-validation-scopes.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي مكافئ: JSON وIDs والحقول والحالات وSHA واعتماديات السجل المعدل والمقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N20.

## A05-N20 — إتمام مسح app والبريد ومحمل الترجمة
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent de8f9d59c9641d4b83703b7bfae81bef1b6c1be4. 4 ملفات أخيرة، 305/305 app في المسح الموجه، config 7/40 وجرد المتبقي 33. وثقت عقود Mailable وJSON CatalogLoader والربط والمستهلكين والأثر وA05-M17/18. [العقود](04-modules/controllers/mail-localization-loader.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي مكافئ: JSON وIDs والحقول والحالات وSHA واعتماديات السجل المعدل ومطابقة مسارات app/config والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N21.

## A05-N21 — إعدادات البنية التحتية والأمان
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 8a3468edb293995ddc65633a009a77c02e7eb902. 10 ملفات config كاملة (9 سجلات جديدة و1 توسعة)، config 17/40، app 305/305. وثقت عقود الهوية والجلسة وAPI والكاش/DB والتخزين والسجل والبث، وA05-M19–M24 مع حدود القيم الافتراضية. [العقود](09-settings/infrastructure-config-contracts.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي: JSON/IDs/حقول/حالات/SHA ومقام config والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N22.

## A05-N22 — إعدادات الإشعارات والهوية الخارجية واللغة
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 01c806b21fc94fecf46629b7072e4cb1262bf654. 9 ملفات config كاملة (9 سجلات جديدة و0 توسعة)، config 26/40، app 305/305. وثقت عقود SMS/mail/Firebase/reCAPTCHA/OAuth/Azure/languages وA05-M25–M30، مع ربط المشكلات السابقة. [العقود](09-settings/notification-localization-config-contracts.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي: JSON/IDs/حقول/حالات/SHA ومقام config والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N23.

## A05-N23 — إعدادات المحتوى والعرض والوسائط والتحقق
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent f336a1b204ee359d9423dff30f847acc81e33f03. 9 ملفات config كاملة (9 سجلات جديدة و0 توسعة)، config 35/40، app 305/305. جدول حقول وقواعد 26 مفاتيح محتوى، وعقود الدول والجداول والتاريخ والوسائط والتنقية والثيمات وBlade وA05-M31–M36. [العقود](09-settings/content-presentation-config-contracts.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي: JSON/IDs/حقول/حالات/SHA ومقام config والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N24.

## A05-N24 — إتمام config وجرد migrations
- 2026-12-02 UTC، مصدر b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent ef0f07f30bec277a67ba52ec32d05266bb2843d9. 5 ملفات config كاملة (5 جديدة و0 توسعة)، config 40/40، app 305/305. عقود 16 نوع سحب وأيامه وdemo ومتطلبات التثبيت وقائمة test وA05-M37–39. جرد 60 migration و55 غير مدرجة في مسح A05 وinstall.sql metadata. [العقود](09-settings/payout-demo-install-config-contracts.md) · [الجرد](03-database/migration-inventory-a05.md). لا تعديل مصدر/DB/Railway أو اختبار وظيفي/بصري. تحقق جزئي JSON/IDs/حقول/حالات/SHA ومقام config/migrations والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. الاستئناف A05-N25.

## A05-N25 — الترحيلات والـDDL: الهوية والإعدادات والدعم
- 2026-12-02 UTC، source b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent ca29e4bda4a05e61de4f176272c0848a5c41cace. 12 migration كاملة، 17/60 (43 متبقية)، app 305/305، config 40/40. طابقنا 12 جدولًا و205 حقلًا من CREATE/ALTER في dump دون بيانات. أضيفت 12 FILE/12 DB/205 COLUMN إلى السجل النشط، A05-M40–43 مع ربط الأدلة السابقة. [TABLES](03-database/TABLES.md) · [الجرد](03-database/migration-inventory-a05.md). تحقق جزئي JSON/IDs/حقول/حالات/SHA/اعتماديات السجلات الجديدة/المقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout. لا تنفيذ migration أو تعديل تطبيق/DB/Railway. الاستئناف A05-N26.


## A05-N26 — الترحيلات والـDDL: الدفع والمحتوى والإشعارات وسجل الدخول
- 2026-12-02 UTC، source b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent d4705a63583ea06759b3e3b9426d0d62f774228a. 12 migration إضافية، 29/60 (31 متبقية)، app 305/305، config 40/40. طابقنا 12 جدولًا و131 عمودًا من CREATE/ALTER دون بيانات؛ 12 FILE/12 DB/131 COLUMN جديدة؛ A05-M44–49. [TABLES](03-database/TABLES.md) · [الجرد](03-database/migration-inventory-a05.md). تحقق جزئي عبر JSON/تفرد IDs في أجزاء file/table/column/حقول واعتماديات السجلات الجديدة/SHA/المقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout، بقية أجزاء registry لم تعاد مراجعتها في هذه الدفعة؛ لا اختبار وظيفي/بصري. لا تعديل تطبيق/DB/Railway أو نشر. الاستئناف A05-N27.


## A05-N27 — ترحيلات الإشعارات والمدونات والطوابير والكتالوج
- 2026-12-02 UTC، source b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 13137c2e57832c2e5b0ff5388c714c375f0e531e. 14 migration (12 + 2 مرتبطة)، 43/60 (17 متبقية)، app 305/305، config 40/40. 12 جدولًا و141 عمودًا من CREATE/ALTER دون بيانات؛ 14 FILE/8 DB/81 COLUMN جديدة، 4 DB سابقة وسعت أدلتها دون تكرار 60 COLUMN؛ M50–54. [TABLES](03-database/TABLES.md) · [الجرد](03-database/migration-inventory-a05.md). تحقق جزئي JSON/تفرد IDs في file/table/column/scope/حقول واعتماديات الجديدة والمعدلة/SHA/المقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout، بقية registry لم تعاد مراجعتها، ولا اختبار وظيفي/بصري. لا تعديل تطبيق/DB/Railway أو نشر. الاستئناف A05-N28.


## A05-N28 — سوق بيع الحسابات والمجموعات والعملات وتغييرات الإعدادات
- 2026-12-02 UTC، source b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent 10f374d79b2ee99a631a943d8eea88aae0e3d86e. 12 migration، 55/60 (5 متبقية)، app 305/305، config 40/40. 8 جداول dump (88 حقلًا) + collections migration-only (6 حقول) + 3 alter (8 حقول موثقة سابقًا). 12 FILE/8 DB/87 COLUMN جديدة؛ 4 DB سابقة وسعت أدلتها؛ M55–59. [TABLES](03-database/TABLES.md) · [الجرد](03-database/migration-inventory-a05.md). تحقق جزئي JSON/تفرد IDs في file/table/column/scope/حقول واعتماديات الجديدة والمعدلة/SHA/المقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout، بقية registry لم تعاد مراجعتها، ولا اختبار وظيفي/بصري. لا تعديل تطبيق/DB/Railway أو نشر. الاستئناف A05-N29.


## A05-N29 — استكمال ترحيلات الهوية والثيم واللغة والمحتوى
- 2026-12-02 UTC، source b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت، parent f15904417f238e766c298dd659b049f4369c4164. آخر 5 migration، مقام target 60/60 (0 متبقية)، app 305/305، config 40/40؛ 2 FILE/1 DB/2 COLUMN جديدة، 3 FILE و7 DB سابقة وسعت أدلتها، مراجعة 3 seeders لإثبات نطاق الكتابة؛ M60–63. [TABLES](03-database/TABLES.md) · [الجرد](03-database/migration-inventory-a05.md). مقارنة Git target/observed أعادت 12 ملفًا؛ لا نقل target. تحقق جزئي JSON/تفرد IDs في file/table/column/scope/حقول واعتماديات الجديدة والمعدلة/SHA/المقام والاستئناف ونطاق الكتابة؛ validator Python الكامل غير منفذ لعدم checkout، بقية registry لم تعاد مراجعتها، لا اختبار وظيفي/بصري. لا تعديل تطبيق/DB/Railway أو نشر. الاستئناف A05-N30.

## A05-N30 — فرق المصدر المرصود والانتقال إلى A06
- 2026-12-02 UTC؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa، parent f92d8e38acdc0d2c85bf594f4ad894e400817bd0. 12 ملفًا (11 patches نصية وbinary metadata)، أدلة overlay في 12 سجلًا مباشرًا، DB:basic_controls وTEST:catalog-campaign و3 TEST جديدة؛ A05-D02–04. [SOURCE-DELTA](14-audit/SOURCE-DELTA.md). target مجمد؛ لا ادعاء نقل أو حداثة الإنتاج، A01 ومستهلكون غير مباشرون متبقون. تحقق جزئي JSON/تفرد IDs في الأجزاء المقروءة/المراجع الجديدة والمعدلة/حالة الاستئناف/نطاق الكتابة؛ لا validator Python كامل أو اختبارات وظيفية/بصرية، لا تعديل تطبيق/DB/Railway أو نشر. A05 PARTIAL؛ A06-N01 التالي.

## A06-N01 — عقد تمويل المحفظة وحركة الأموال
- 2026-12-03 UTC؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa، parent 95c3fd9e5855f461d72de3c0f35dd91cde85e56e. [عقد التمويل](07-scenarios/business/wallet-funding-ledger.md): quote/formula والـWEB/API mapping والرصيد/ledger والواجهتان daybreak/nightfall، 11 FILE و3 DB وسعت أدلتها و3 TEST جديدة؛ F01–F03. source-only؛ light paths غير مثبتة، لا runtime/visual/validator Python كامل. تحقق جزئي JSON/تفرد IDs في الأجزاء المقروءة والاعتماديات الجديدة وstate/نطاق الكتابة. لا تطبيق/DB/Railway أو نشر. الاستئناف A06-N02.
## A06-N02a — writers/readers للرصيد وتسوية السوق
2026-12-02 UTC | parent 52e9e2abbef3734cfa020ae6097facb093c341c7 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 12 مسارًا بأدلة موجهة؛ 11 سجلات FILE قائمة محدثة، 1 مسارات بلا سجل في هذا الجزء (app/Console/Commands/SellPostPaymentRelease.php)؛ 3 خطط اختبار جديدة، 4 ملاحظات جديدة F04–F07 وتوسيع W03. [العقد](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي من parse JSON/JSONL وتفرد IDs عبر الأجزاء الثلاثة المعدلة، إحالات الاختبارات الجديدة ضمن الأجزاء المقروءة، الحالة ونطاق docs؛ لم يُنفذ validate_docs.py أو تحقق شامل لكل registry/links أو PHP/DB/browser. لا تعديل تطبيق/DB/نشر. التالي A06-N02b.
## A06-N02b — payout lifecycle / refunds
2026-12-02 UTC | parent 6421333aae0ec0c41bac4841fc4d11a2c3c6e03e | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 16 مسارًا بأدلة موجهة (8 app/3 routes/5 views)، 10 FILE rows و4 DB rows محدثة، 6 مسارًا لم يوجد FILE row له في الجزء المقروء (app/Traits/Notify.php, resources/views/themes/dark/user/daybreak/payout/request.blade.php, resources/views/themes/dark/user/nightfall/payout/request.blade.php, resources/views/themes/dark/user/daybreak/payout/confirm.blade.php, resources/views/themes/dark/user/nightfall/payout/confirm.blade.php, resources/views/admin/payout/logs.blade.php؛ لا تكرار أو إضافة قبل مطابقة بقية registry). 3 ملاحظات جديدة F08–F10 و4 خطط اختبار، توسعة W03/F02/F07/P02 بلا IDs مكررة. [العقد](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي parse JSON/JSONL وتفرد IDs عبر الأجزاء الثلاثة وإحالات الاختبارات الجديدة ونطاق docs والحالة؛ لا Python validator شامل أو PHP/DB/browser/بوابة. التالي N02c، A06 PARTIAL؛ لا تعديل تطبيق/DB/نشر.
## A06-N02c — market checkout / payout history
2026-12-02 UTC | parent 90ccaa3de6356dde674f8f6458190c6f78f6befa | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. مسح 10 ملفات app كامل موجه، 6 قوالب إضافية؛ 8 FILE محدثة و2 FILE جديدة بعد بحث IDs في 17 جزءًا، 11 VIEW محدثة (5 سابقة+6 جديدة)، 4 ملاحظات F11–F14 واختباران. [العقد](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي من parse وتفرد 637 IDs في الأجزاء الأربعة المعدلة ومراجع الاختبارات الجديدة؛ محاولة جمع كل الأجزاء في عملية واحدة تجاوزت حد الاتصالات؛ لا validate_docs.py أو تحقق شامل للروابط/التبعيات ولا PHP/DB/browser. التالي N02d لأن البحث الافتراضي غير صالح للحصر. لا تعديل تطبيق/DB/نشر.
## A06-N02d — مسح المستهلكين الماليين 1
2026-12-03 | parent 63db6bb652298fa8f20edbfc2caacbe81ae74094 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 32 ملف app PHP كاملة إضافية، cumulative 42/305 للمسح الموجه؛ Jobs 6/6 وConsole/Commands 5/5؛ 29 FILE rows محدثة، 3 مسارات بلا FILE row في الجزء المقروء (Jobs/UserAllRecordDeleteJob.php, Jobs/UserNotificationTempletes.php, Jobs/UserTrackingJob.php، لا تضف قبل مطابقة بقية registry). F15–F16 واختباران، توسعة Q04/A02-P01. [المسح](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي JSON/JSONL وتفرد 439 IDs في الجزأين ومراجع الاختبارات الجديدة، لا validator شامل أو PHP/DB/browser. لا تعديل تطبيق أو DB أو نشر. التالي N02e.
## A06-N02e — مسح المستهلكين الماليين 2
2026-12-03 | parent 5d842254fb7d04d52bd35fd0fdf9960312eb3a4c | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 48 ملفات app كاملة جديدة، cumulative 90/305؛ 43 FILE rows محدثة + RouteServiceProvider، 5 بلا FILE row في الجزء المقروء (Traits/ContentDelete.php, Traits/CurrencyRateUpdate.php, Traits/Nagad.php, Traits/Translatable.php, Traits/Upload.php؛ مطابقة بقية registry قبل إضافة). 1 ملاحظة F17 و1 test plan، توسعة A05-P03 مع قراءة 8 routes وbootstrap/provider، لا route:list. [المسح](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي JSON/JSONL وتفرد 440 IDs في الجزأين ومراجع الاختبار الجديد، لا validator شامل أو PHP/DB/browser. لا تعديل تطبيق أو DB أو نشر. التالي N02f.
## A06-N02f — مسح المستهلكين الماليين 3
2026-12-03 | parent d9d9187f86111f53b4c7468ab0b11d4ed23e563a | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 50 app files جديدة كاملة، cumulative 140/305، جميع controllers مقروءة، Models 15/54؛ 50 FILE rows محدثة و0 بلا FILE row في الجزء المقروء (لا شيء؛ لا إضافة قبل مطابقة بقية registry). F18 واختبار واحد. [المسح](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي JSON/JSONL وتفرد 441 IDs ومراجع الاختبار؛ لا validator شامل أو PHP/DB/browser. لا تعديل تطبيق/DB/نشر. التالي N02g.
## A06-N02g — مسح المستهلكين الماليين 4
2026-12-03 | parent 942e1ff0bc1ebb1d31885f33f03c831a21a217ec | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 65 app files جديدة للمقام، cumulative 205/305، Models 54/54، Providers 5/5، Requests 9/9، non-adapter Services 13/13؛ 65 FILE rows محدثة و0 بلا FILE row في الجزء المقروء (لا شيء؛ لا إضافة قبل مصالحة registry). توسعة المخاطر الحالية دون IDs جديدة + test plan واحد. [المسح](07-scenarios/business/wallet-funding-ledger.md). تحقق JS جزئي JSON/JSONL وتفرد 442 IDs ومراجع الاختبار؛ لا validator شامل أو PHP/DB/browser. جرد root بطلب trailing slash لم يعد JSON؛ التالي N02h. لا تعديل تطبيق/DB/نشر.
## A06-N02h — إتمام المسح خارج موصلات الدفع
2026-12-03 | parent a5336828779941be86311cd0452ab0182482bb22 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. قراءة 48 ملفات جديدة؛ مصالحة 253/305 فريدة مع Git tree غير truncated؛ 52 متبقية (45 Gateway/7 Payout). 46 FILE محدثة، 8 FILE جديدة لمصالحة N02d/e بعد تحقق المعرفات في جميع الأجزاء الـ17، 2 فجوات جديدة في file-01 (Helpers/GoogleAuthenticator.php, Helpers/UserSystemInfo.php؛ لا إضافة دون مصالحة). توسعة S06/Q04 وA03-S04/S05 دون IDs جديدة، حالات اختبار غير منفذة. تحقق JS جزئي من تفرد 450 IDs في الجزأين وJSON/JSONL، تحقق قائمة المعرفات الثمانية عبر أجزاء منفصلة، لا validator Python أو PHP/DB/browser. [المسح](07-scenarios/business/wallet-funding-ledger.md). لا تعديل تطبيق/DB/نشر. التالي N03a.
## A06-N03a — gateway dispatcher and first seven adapters
2026-12-03 | parent 2fec7a6a712c1b137c6eb04ef07fc5f7af73c82d | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Gateway files جديدة في المسح، 15 supporting files إعادة قراءة، cumulative 260/305؛ 16 FILE rows محدثة، 6 أدلة بلا FILE row في الجزء المقروء (resources/views/payment/card.blade.php, resources/views/payment/cashonex.blade.php, resources/views/payment/crypto.blade.php, resources/views/payment/redirect.blade.php, resources/views/admin/payment_methods/edit.blade.php, resources/views/admin/payment_methods/list.blade.php؛ قوالب VIEW تُصالح في دفعة مستقلة دون إنشاء FILE مكرر). F19–F20 و2 tests؛ verify JSON/JSONL وتفرد 452 IDs ومراجع الاختبارات الجديدة؛ لا validator كامل أو runtime/UI/DDL/مزود. [العقد](07-scenarios/business/wallet-funding-ledger.md). لا تعديل تطبيق/DB/نشر. التالي N03b.
## A06-N03b — gateway contracts batch two
2026-12-03 | parent 878fcf460664cc2b505b0dfa2c21b0706b04909f | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Gateway files جديدة و6 داعمة، cumulative 267/305؛ 8 FILE و10 VIEW محدثة (6 من N03a)، 1 بلا FILE row (composer.json). F21–F22 و2 test plans؛ تحقق JS جزئي JSON/JSONL وتفرد 654 IDs في 4 أجزاء، مراجع الاختبارات، لا validator كامل أو runtime/UI/DDL. [العقد](07-scenarios/business/wallet-funding-ledger.md). التالي N03c. لا تعديل تطبيق/DB/نشر.
## A06-N03c — gateway contracts batch three
2026-12-03 | parent 35bac074e01028198b9fe6717c5b5d454da7cb6b | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. N03b recovered fast-forward before work. 7 Gateway files جديدة، 11 داعمة (4 views، 6 routes، BasicService)، cumulative 274/305؛ 8 FILE و4 VIEW محدثة، 0 gaps (لا شيء). F23–F24 و2 test plans؛ تحقق JS جزئي JSON/JSONL وتفرد 656 IDs ومراجع الاختبارات في 4 أجزاء، لا validator كامل أو runtime/UI/DDL. [العقد](07-scenarios/business/wallet-funding-ledger.md). التالي N03d. لا تعديل تطبيق/DB/نشر.
## A06-N03d — gateway contracts batch four
2026-12-03 | parent 91092e887ea9763ce55ab888aaa6e86447b6df26 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Gateway files جديدة، 4 داعمة وTABLES.md، cumulative 281/305؛ 8 FILE و3 VIEW محدثة، 3 FILE مستكملة بعد فحص 17 جزءًا، 0 gaps (لا شيء). F25–F26 و2 test plans؛ تحقق JS جزئي JSON/JSONL وتفرد 661 IDs في 4 أجزاء ومراجع الاختبارات، لا validator كامل أو runtime/UI/DDL. [العقد](07-scenarios/business/wallet-funding-ledger.md). التالي N03e. لا تعديل تطبيق/DB/نشر.
## A06-N03e — gateway contracts batch five
2026-12-03 | parent e0b432895762f971645726f0af02985a2c6c53e2 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Gateway files جديدة (5 adapters +2 helpers)، 4 views داعمة، cumulative 288/305؛ 7 FILE و4 VIEW محدثة، 0 gaps (لا شيء). F27–F28 و2 test plans؛ تحقق JS جزئي JSON/JSONL وتفرد 563 IDs في 3 أجزاء ومراجع الاختبارات، لا validator كامل أو PHP lint/runtime/UI/DDL. [العقد](07-scenarios/business/wallet-funding-ledger.md). التالي N03f. لا تعديل تطبيق/DB/نشر.
## A06-N03f — gateway contracts batch six
2026-12-03 | parent 0f4ef0780fdba375671cb1719519c0acb4ac6c5d | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 Gateway files جديدة و6 داعمة، cumulative 295/305؛ 12 FILE و1 VIEW محدثة، 0 gaps (لا شيء). F29–F30 و2 test plans؛ تحقق JS جزئي JSON/JSONL وتفرد 565 IDs في 3 أجزاء ومراجع الاختبارات، لا validator كامل أو PHP/runtime/UI/DDL. [العقد](07-scenarios/business/wallet-funding-ledger.md). التالي N03g. لا تعديل تطبيق/DB/نشر.
## A06-N03g — final gateway and payout adapter contracts
2026-12-02 UTC (2026-12-03 local) | parent 3f3d4a3a01db0d9db07f72dc033e4e48d024c21d | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 10 app files جديدة و3 views داعمة؛ مصالحة شجرة app غير المقتطعة: 305/305 مسح مالي موجه، 45/45 Gateway و7/7 Payout. 10 FILE و3 VIEW تحديث أدلة و3 TEST plans؛ تحقق JS جزئي JSON/JSONL وتفرد 568 IDs في 3 أجزاء، مراجع الاختبارات الجديدة، لا validator Python كامل أو runtime/UI/DDL. F31–F33؛ [العقد](07-scenarios/business/wallet-funding-ledger.md). A06 PARTIAL؛ التالي A07-N01، لا تعديل تطبيق/DB/نشر.
## A07-N01 — identity and administrative authorization
2026-12-02 UTC (03 local) | parent c6046f70e93e6baa380c347ffe6fee60c70a79a1 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed ثابت 55e286591ac09b60129153c364212d4d5f1067aa. 20 أدلة FILE (منها config/role.php مضاف بعد فحص الأجزاء 17)، 4 VIEW، 5 ROLE و2 JOURNEY و2 TEST؛ 12 مجال config. A07-S01–04؛ [الصلاحيات](11-security/PERMISSIONS.md). تحقق JS جزئي تفرد 678 IDs في الأجزاء المتأثرة ومراجع السجلات الجديدة، JSON/JSONL، لا validator كامل أو اختبار حي؛ A07 PARTIAL؛ التالي N02. لا تعديل تطبيق.
## A07-N02a — WEB and admin authentication/recovery
2026-12-03 local | parent 85219ae7493e8d669641148d811b2a4d2cf74f7f | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 10 controllers و11 VIEW، 4 JOURNEY و2 TEST، A07-S05–07. دليل framework reset trait والمسارات. تحقق جزئي JS لتفرد 779 IDs في الأجزاء الستة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N02b. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N02b — API authentication, verification, 2FA and social identity
2026-12-03 | parent 2074206796089057655a4afa6ece0e262109a484 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 10 ملفات مصدر و12 VIEW، 5 JOURNEY و3 TEST، A07-S08–11. دليل المسارات ونموذج User؛ قالبا light dashboard twoFA المفترضان أعادا 404، لا حكم قبل حل template/getDash. تحقق جزئي JS لتفرد 787 IDs في الأجزاء الستة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N03. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N03a — KYC lifecycle and document privacy
2026-12-03 | parent c6e233d6e348bb39ce70b8428ebfe98a94da5438 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 13 ملفات مصدر (بعضها ranges) و10 VIEW، 3 JOURNEY و3 TEST، A07-S12–16. تصحيح نسبة مجموعة Socialite الإدارية في N02b بأقواس routes. تحقق جزئي JS لتفرد 793 IDs في الأجزاء الستة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N03b. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N03b — middleware and account lifecycle
2026-12-03 | parent 23d6ac35a496d68552f0bf13ff908817529688de | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 20 ملفات مصدر (15 middleware و5 ملفات حساب/job وبعضها ranges)، جرد 22/22 middleware تراكمي؛ 11 VIEW، 4 JOURNEY و4 TEST، A07-S17–20 وتوسعة D06/A02/Q04. تحقق جزئي JS لتفرد 701 IDs في الأجزاء الخمسة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N03c. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N03c1 — checkout and financial resource ownership
2026-12-03 | parent 5c4b5a0ef8dbb4404e5195921f7686877c07158b | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 17 ملفات مصدر controller/trait/model (ranges/scan) و5 ملفات route، مصفوفة 8 مجالات حماية، 2 JOURNEY و3 TEST، A07-S21–23 وتوسعة D06/A02-P01/A06. القوالب مرجع سابق دون إعادة قراءة/اختبار. تحقق جزئي JS لتفرد 506 IDs في الأجزاء الثلاثة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N03c2. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N03c2 — marketplace, inventory custody and provider identity
2026-12-03 | parent d877ca72dee1cf0b73dfe8f8f32679675051cec0 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 20 ملف مصدر موجه (ranges/scan)، 8 مجالات حماية، 3 JOURNEY و4 TEST، A07-S24–29 وتوسعة D06/A05-P01–04/A06. أضيف FILE:project/project/app/Traits/SellPostTrait.php بعد ثبوت غيابه من file-01 (ليس ادعاء اكتمال الجرد). القوالب مرتبطة بأدلة سابقة دون إعادة قراءة/اختبار. تحقق جزئي JS لتفرد 514 IDs في الأجزاء الثلاثة ومراجع السجلات الجديدة وJSON/JSONL، لا validator Python أو runtime. A07 PARTIAL؛ التالي N04. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N04a — support, messaging and privacy
2026-12-03 | parent 3620220f3d599b1a054890b03662dfa7330950cb | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 26 ملف app موجه (ranges/scan) وchannels و5 route ranges، 10 مجالات، 2 JOURNEY و4 TEST، A07-S30–36 وتوسعة Q06/M23/M28/M43/M49/D06. تحقق جزئي JS لتفرد 520 IDs في الأجزاء الثلاثة ومراجع السجلات الجديدة وJSON/JSONL؛ لا validator Python أو runtime. A07 PARTIAL؛ التالي N04b للواجهات والإعدادات والخصوصية. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.
## A07-N04b — UI consumers, notification configuration and activity privacy
2026-12-03 | parent ad0f1df348cb8cf4f2faa279080893511acfaa21 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 30 قالبًا قراءة موجهة و5 ملفات config/controllers، 3 TEST، S37–38 وتوسعة S30–36. تحقق JS جزئي لتفرد 931 IDs في الأجزاء السبعة ومراجع الاختبارات الجديدة وJSON/JSONL؛ لا validator Python أو runtime، لا معاينة بصرية أو ملفات اعتماد أو اتصال حي. public وconfig/location.php lookup أعادا 404، يلزم استكمال مسار الأصول ومزود Location. A07 PARTIAL؛ التالي N05. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق.

## A07-N05 — security acceptance reconciliation / A08 handoff
2026-12-03 UTC | parent 0900205c3d961e265a1a22298618c8cf707cea57 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. مراجعة قبول دون إعادة مسح: 5 ROLE، 25 JOURNEY، 28 security TEST PENDING، 38 A07-Sxx مفتوحة؛ مصفوفة الموانع وتمييز فاعلي المزود/العامل والسياقات الفرعية. تحديث الاعتماديات المصدرية لأدوار قائمة دون IDs جديدة؛ تحقق JS للـ19 جزءًا (1869 ID فريدًا ومراجع dependency/alias/freshness ضمن الفحص)، لا validator Python أو runtime أو فحص بصري. A07 PARTIAL، التالي A08-N01 جرد الواجهات والأصول. [الصلاحيات](11-security/PERMISSIONS.md). لا تعديل تطبيق/DB/نشر.

## A08-N01 — UI source tree and asset roots
2026-12-03 UTC | parent 26e011083e4dcc06dbe69e7ce539f7ea86b8601f | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. طابقت 433 VIEW مسارًا (0 مفقود/زائد)، 351/351 blob evidence حرفي؛ 1900 assets blob (61 CSS/103 JS) من 5 شجرات غير مبتورة وجذرها؛ 4 أغلفة وlocale-styles و7 entry/source files موجهة، تحديد worker في الجذر وتوسعة S35/S37. سجل FILE +7 دون تغيير VIEW أو التطبيق. تحقق JS من مسارات VIEW وتفردها ومراجع FILE الجديدة وJSON/JSONL؛ لا validator Python أو تشغيل أو اختبار مرئي، المقامات PAGE/UI معلقة. [الأثر](06-components/IMPACT-MATRIX.md)، A08 PARTIAL، التالي A08-N02.

## A08-N02 — theme selection, shared navigation and dashboard layouts
2026-12-03 UTC | parent 3523ac56e4054e2cb7713e4c012ed162313cf0a5 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 20 VIEW updated (source ranges/consumer dependencies)، 3 TEST PENDING، A08-U01/U02 وتوسعة A03-W04/CA11. فصل storefront theme/customer dashboard/admin appearance/locale، menu/cache/stack/roles. تحقق JS لتفرد IDs في الأجزاء السبعة المقروءة ومراجع الاعتماديات المضافة وJSON/JSONL، لا validator Python أو browser/runtime. A08 PARTIAL، التالي N03. [الأثر](06-components/IMPACT-MATRIX.md). لا تعديل تطبيق.

## A08-N03 — dashboard asset and interaction contracts
2026-12-03 UTC | parent 471819709dbd4f06742007d9f217e0358007348e | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 7 assets (3 CSS طويلة مسح selectors، 3 JS وlocale CSS قراءة)، +6 FILE، 7 VIEW/9 روابط، 3 TEST PENDING، A08-U03–05 وتوسعة U01. تعارض chart Nightfall مثبت مصدريًا لا ظهور حي؛ Light asset consumers UNKNOWN. تحقق JS لتفرد IDs في 7 أجزاء ومراجع مضافة وJSON/JSONL؛ لا validator Python أو browser/runtime. A08 PARTIAL، التالي N04. [الأثر](06-components/IMPACT-MATRIX.md). لا تعديل تطبيق.

## A08-N04 — WEB route/view reconciliation
2026-12-03 UTC | parent 03c5a7565d2dd71f61dd3fd781066544e785b2b4 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 129 definitions/3 files، 23 existing +106 ROUTE، 100 VIEW candidates matched in initial scan، A08-U06؛ حفظ دفعة مخففة بعد حد tool calls، VIEW edges/test plan pending. تحقق JS من identity/JSONL/dependencies المضافة إلى FILE؛ لا validator Python أو route:list/browser. [المصفوفة](05-pages/web-route-view-map.md). التالي N05. لا تعديل تطبيق.

## A08-N05a — Admin route/view reconciliation (auth/profile/dashboard/staff)
2026-12-03 UTC | parent 3f76da13b36f63a0e5149dfc54923e344fd33425 | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. ربط ROUTE/FILE/VIEW و3 TEST PENDING؛ A08-U07 وفجوات profile مع إعادة استخدام معرفات الأمن والمؤشرات. [الدليل](05-pages/admin-route-view-map.md). تحقق Python validator فعلي قبل/بعد الدفعة، مع مراجعة الروابط المحلية والمعرفات؛ لا PHP/DB/HTTP/browser أو إنتاج. لا تعديل التطبيق؛ التالي STATE. قيود validator غير المتاح في الدفعات القديمة تاريخية.

## A08-N05b1 — Control Panel route/UI/settings writer contracts
2026-12-03 UTC | parent 24290e1490e37843ea7d08998305e4aa98d5bf0e | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. ربط مسارات إعدادات الإدارة وواجهاتها وكتّاب DB/env والمستهلكين؛ أول3 SETTING field records و3 TEST PENDING؛ U08/U09 وتوسعة مخاطر M01/M23/M27/S37 دون تكرار. [الصفحات](05-pages/admin-control-panel-map.md) و[العقود](09-settings/control-panel-writers.md). Python validator/روابط محلية/target paths فحصت، لا تشغيل PHP أو DB/HTTP/browser/SMTP/S3/Pusher/Firebase. جميع التغييرات docs فقط؛ نقطة التالي STATE.

## A08-N05b2 — Notification, SMS, plugin and language route/UI contracts
2026-12-03 UTC | parent 26c43a2ccb8ca60a041aa49aeeaced6ccf390f6f | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. ربط المسارات بالعرض/الحفظ، 5 FEATURE و3 JOURNEY و4 SETTING و5 TEST PENDING؛ U10/U11/U12 مع حفظ المراجع السابقة. [المصفوفة](05-pages/admin-notification-language-map.md) و[العقود](09-settings/notification-language-plugin-writers.md). فحص Python validator والروابط المحلية وتعريفاتroutes/targetpaths؛ لاPHP/DB/HTTP/browser أو إرسالSMS/Azure. docs فقط، نقطة التاليSTATE.

## A08-N05c1 — Support, gateway and CMS route/UI reconciliation
2026-12-03 UTC | parent 2de0e3f713325fdf8f3028e8f3d85a61724c728e | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. مصدر الدعم/الإشعارات وتهيئة Gateway و CMS ربطبالـ VIEW/actions والحقول والمستهلكين؛ 5 FEATURE و 4 JOURNEY جديدة وتوسعة journey الدعم، 3 SETTING و 6 TEST PENDING. U06 توسع و U13/U14/U15/U16 ،بقاء A06/A07/W10 ومخاطرالوسائط دونتكرار. [المصفوفة](05-pages/admin-support-website-map.md). فحص Python validator والروابطو targetpaths/route identities ؛لا PHP/DB/HTTP/browser أوإرسال/دفع. docs فقط؛نقطةالتالي STATE.

## A08-N05c2a — Customer and financial-log route/UI reconciliation
2026-12-03 UTC | parent 883bb3dc0d1d736caacdb66554510b1c6f5cac2c | target b405dd9107583929ea280e091a945f0ced4ccba8 | observed 55e286591ac09b60129153c364212d4d5f1067aa ثابت. 48 تعريفًا (47 جديدة و action بهويتهالمحفوظة)، 3FEATURE و 2JOURNEY جديدةوتوسعةرحلةالمستخدم، 2SETTING و 6TEST PENDING ؛ U06 توسع و U17/U18/U19 و F10 تفصيل. [المصفوفة](05-pages/admin-customer-ledger-map.md). ربط observedUser/list دونتبديل target ؛ Python validator/links/identities فحصت،لا PHP/DB/HTTP/browser/queue/mail أومال. docs فقط؛نقطةالتالي STATE.

## A08-N05c2b1 — Blog resource expansion and UI/save contracts
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `619abcf68891743802456f7127c893ee42350e37` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.

فصل 2resource إلى14إجراء مشتق من framework المثبت و7explicit؛ 7VIEW و2FEATURE و1JOURNEY و5TEST PENDING. توسعةU06 وU20–U23؛ مخططM51/M52 محفوظ دونتكرار. [المصفوفة](05-pages/admin-blog-map.md). Python validator قبل الدفعة:2266 records/0 errors/33warnings؛ نتيجة بعد الدفعة في سجل التحقق أدناه. جميع التغييرات docs فقط؛ PHP/DB/HTTP/browser/upload و84تركيبةعرض NOT_RUN. التالي STATE إلى L438–490 دونإعادة المدونة.


جودة الدفعة: Python validate_docs.py بعد التحديث:2296 records،0 errors،33 warnings (نفس عدد تحذيرات ما قبل الدفعة)؛ فحص روابط الوثائق الثلاث المحلية دون مفقود، ومصالحة21endpoint/14derived/7explicit/4unresolved. لا يثبت ذلك صحة التشغيل أو جميع الروابط الخارجية.

## A08-N05c2b2a — Tail settings reconciliation (part 1)
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `69754180f25a690b3e67e700c95060c922829f7c` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
8 explicit L438–449، 6 VIEW محدثة، 3 TEST PENDING؛ U24/U25 وتوسعة M29/S12/S37. [المصفوفة](05-pages/admin-tail-settings-map.md). تحقق جزئي JS: 336 سجلًا في الأجزاء الأربعة المعدلة، JSONL صالح، IDs/semantic identities فريدة داخلها، CURRENT مطابق target وروابط VIEW الجديدة محلولة؛ جرد أجزاء endpoint العشرة لم يظهر مطابقات Templete/CookiePolicy أو تعريفات هذه المسارات. لم ينفذ Python validator أو فحص جميع روابط/اعتماديات السجل بسبب حد الاستدعاءات وعدم checkout؛ يجب تشغيله قبل قبول الدفعة الكامل. لا PHP/DB/HTTP/browser/OAuth/upload؛ 72 تركيبة عرض NOT_RUN. docs فقط؛ التالي STATE إلى L453–490.

## A08-N05c2b2b — Admin KYC/payout tail route and UI reconciliation
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `6be9fa5289dbc1267486bb8049cab53e02782319` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
25 explicit جديدة +2 محفوظة في endpoint-06، 11 VIEW، 3 handlers غير محلولة، 3 TEST PENDING؛ توسعة S14/S16/U06 وU26/U27. [المصفوفة](05-pages/admin-kyc-payout-map.md). تحقق JS جزئي: 391 سجلًا في خمسة أجزاء معدلة/مرجعية، JSONL/required fields/IDs/semantic identities/CURRENT/VIEW dependencies الجديدة صالحة؛ فحص الأجزاء العشرة سابق للهوية، وFILE للمعالجات الثلاثة موجود. Python validator الكامل غير منفذ (لا checkout، حد الاستدعاءات)، لا تحقق لجميع المراجع القديمة. 120 تركيبة عرض NOT_RUN؛ لا PHP/DB/HTTP/browser/مال. docs فقط، STATE التالي admin-module.

## A08-N06a — Currency and catalog admin-module reconciliation
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `80f74d3457f836a3ace712764e52ba14e57c1ab9` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
39 explicit L26–81: 10 جديدة و29 هوية سابقة محدثة (7 category/22 TopUp)، 2 VIEW للعملات و2 TEST PENDING، U28 وتوسعة U24/D06. [الخريطة](05-pages/admin-module-currency-catalog-map.md). تحقق JS جزئي: 467 سجلًا في خمسة أجزاء معدلة/مرجعية؛ JSONL/required fields/IDs/semantic identity/CURRENT وروابط VIEW للمسارات المعنية سليمة. جرد سابق للأجزاء العشرة يثبت عدم وجود تعريفات العملات؛ لم ينفذ Python validator الكامل أو كل روابط/اعتماديات السجل بسبب حد الأدوات وعدم checkout. 12 تركيبة عرض NOT_RUN؛ لا PHP/DB/HTTP/browser أو صرف حي. docs فقط، STATE التالي Card.

## A08-N06b — Card catalog and stock route reconciliation
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `dfc525783ff810cfc94c4e0b175cfa8c54c3820b` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
32 explicit قائمة بلا endpoint جديد، 8 مصدر أقدم تمت مصالحته، 3 VIEW code evidence، 1 TEST PENDING؛ U29 وتوسعة S27/U24. [الخريطة](05-pages/admin-module-card-stock-map.md). تحقق JS جزئي 404 سجلًا في أربعة أجزاء معدلة؛ JSONL/required fields/IDs/semantic identity/CURRENT وروابط VIEW للمعني سليمة؛ جرد الأجزاء العشرة سابقًا في الدفعة أكد 32 هوية وFILE للثلاثة موجود. Python validator الكامل غير منفذ (لا checkout وحد الأدوات) ولا فحص كامل لكل الاعتماديات. 72 تركيبة مرجعية سابقة VISUAL_NOT_TESTED؛ لا PHP/DB/HTTP/browser/CSV/أكواد. docs فقط، STATE التالي Orders.

## A08-N06c — Admin order route and view reconciliation
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `dd78e6cc7def1feadc5c93a7fc1908193850f37a` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
11 explicit قائمة، 4 VIEW أدلة/روابط، 1 TEST PENDING، توسعة A04-UI04 وتثبيت A02-UI01/UI07 وD06/S28. [الخريطة](05-pages/admin-module-orders-map.md). تحقق JS جزئي 405 سجلًا في أربعة أجزاء معدلة؛ JSONL/required fields/IDs/semantic identity/CURRENT وروابط VIEW المعنية سليمة؛ جرد الأجزاء العشرة أكد 11 هوية وFILE للمعالجين موجود. Python validator الكامل غير منفذ (لا checkout/حد الأدوات) ولا فحص جميع الاعتماديات. 48 تركيبة مرجعية سابقة VISUAL_NOT_TESTED؛ لا PHP/DB/HTTP/browser/مال/أكواد. docs فقط، STATE التالي Marketing.

## A08-N06d — Marketing admin routes and views
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `0a2470de09cb6457d3abd2cc138694a5b19037c4` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
16 explicit جديدة، 5 VIEW (4 PENDING سابقًا)، 2 TEST PENDING، U30/U31 وتوسعة U29؛ [الخريطة](05-pages/admin-module-marketing-map.md). تحقق JS جزئي 396 سجلًا في أربعة أجزاء معدلة؛ JSONL/required fields/IDs/semantic identity/CURRENT وروابط VIEW المعنية سليمة؛ فحص الأجزاء العشرة أكد غياب التعريفات، FILE للمعالجات الثلاثة مثبت. Python validator الكامل غير منفذ (لا checkout/حد الأدوات) ولا فحص جميع الاعتماديات. 60 تركيبة مخططة منها48 جديدة، VISUAL_NOT_TESTED؛ لا PHP/DB/HTTP/browser أو مال. docs فقط، STATE التالي السوق.

## A08-N06e1 — Marketplace categories and posts admin routes
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `541f139e70c85750037ce9d63618e9a45d6373e8` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
15 explicit جديدة، endpoint-11 جديد بعد endpoint-10 (80)، 6 VIEW من PENDING، 2 TEST PENDING، U32/U33 وتوسعة U24/S26؛ [الخريطة](05-pages/admin-module-marketplace-map.md). تحقق JS جزئي 413 سجلًا في خمسة أجزاء معدلة/مرجعية؛ JSONL/required fields/IDs/semantic identity/CURRENT وروابط VIEW المعنية؛ فحص endpoint-01..10 أكد غياب التعريفات، FILE المعالج مثبت. Python validator الكامل غير منفذ (لا checkout/حد الأدوات) ولا فحص جميع الاعتماديات. 72 تركيبة مخططة VISUAL_NOT_TESTED؛ لا PHP/DB/HTTP/browser أو مال/رسائل. docs فقط، STATE التالي L221–244.

## A08-N06e2 — Marketplace settlement, chat and user activity
2026-12-03 UTC | المالك: محلل التوثيق | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | parent `c2678aa61e19e0c6f7937bbf6d13efce8777bf89` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED.
10 explicit جديدة (8 handlers محلية و2 UNRESOLVED)، 2 VIEW PENDING→PARTIAL وofferList توسعة، 2 TEST PENDING؛ U34 وتوسعة U06/F16/S26/S32/S35/S36/U29. [الخريطة](05-pages/admin-module-marketplace-map.md). تحقق JS جزئي 686 سجلًا في أربعة أجزاء معدلة/مرجعية: JSONL/required fields/IDs/CURRENT/semantic identity في endpoint-11 وروابط الاعتماديات المعنية (layout مرجع سابق)؛ جرد endpoint-01..11 أكد غياب التعريفات السابقة. Python validator الكامل غير منفذ (لا checkout) ولا تحقق كل الاعتماديات؛ 24 تركيبة مخططة و12 مرجعية VISUAL_NOT_TESTED، لا PHP/DB/HTTP/browser/مال/رسائل. docs فقط؛ STATE التالي API.

## A08-N07a — API route registration reconciliation
2026-12-03 UTC | parent `846bd233876a82644511e8b738aeef348943892b` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت | PARTIAL / STATIC_ONLY. 95/95 identities existing؛ 73 freshness updated؛ 88 local methods/4 trait/2 unresolved/1 closure، 14 controller method inventories و1 TEST PENDING؛ U06 توسعة A04-O09/S08/S10/S14/S21. [العقود](10-integrations/API-CONTRACTS.md). تحقق JS جزئي 662 سجلًا في ثلاثة أجزاء؛ IDs/aliases/semantic identities/required fields/CURRENT/JSONL وروابط FILE الجديدة، source registration match 95/95 (جرد 11 جزءًا سابقًا في الدفعة)، لا validator Python الكامل أو كل روابط السجل لعدم checkout؛ لا route:list/PHP/DB/HTTP/client/browser أو مال/رسائل. docs فقط؛ STATE التالي dynamic registration.

## A08-N07b — Framework generated routes and CMS fallback precedence
2026-12-03 UTC | parent `7f1915cbb526378c7a208fffcf29f06ffac0013e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 11 Auth derived (4 existing/7 new) + fallback 1؛ 8 new IDs/4 existing evidence، 2 TEST PENDING، U06/S05/S06/M14 توسعة؛ [المصفوفة](05-pages/web-route-view-map.md). تحقق JS جزئي 897 سجلًا في ستة أجزاء معدلة/مرجعية: IDs/aliases/semantic identity/required fields/CURRENT/JSONL وروابط الاعتماديات الجديدة، جرد 11 endpoint parts سابقًا للتحقق من الهويات؛ لم ينفذ Python validator الكامل أو كل الاعتماديات لعدم checkout. لا route:list/cache/PHP/DB/browser/mail أو بيانات حيّة. docs فقط، STATE التالي PAGE/UI auth.

## A08-N08a — Storefront authentication PAGE/UI inventory
2026-12-03 UTC | parent `6e2745a6c460ce8921f8e65955c884febc200505` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 5 PAGE (4 source/1 confirm unresolved)، 57 UI-ELEMENT initial، 10 VIEW updated، 2 TEST PENDING؛ U35/U36 وتوسعة S05/S07. [الواجهة](05-pages/storefront-auth-ui-map.md). تحقق JS جزئي 961 سجلًا في تسعة أجزاء معدلة/مرجعية؛ JSONL/IDs/aliases/required fields/CURRENT والاعتماديات الجديدة؛ أسماء الأجزاء الجديدة غير موجودة بجرد registry. لا Python validator الكامل أو كل الاعتماديات لعدم checkout؛ 48 VISUAL_NOT_TESTED/12 BLOCKED_RENDER؛ لا PHP/DB/HTTP/browser/mail/OAuth. docs فقط، STATE التالي CMS.

## A08-N08b — CMS renderer and section inventory
2026-12-03 UTC | parent `98db66bb484cb09c5a7c3f07e5b61eb7055b261d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE dynamic، 27 sections +4 wrappers، 31 VIEW evidence (18 PENDING→PARTIAL)، 14 UI-ELEMENT section-level initial، 2 TEST PENDING، U37–U39. [الدليل](05-pages/storefront-cms-ui-map.md). تحقق JS جزئي 928 سجلًا في ثمانية أجزاء مرجعية/معدلة؛ IDs/aliases/required fields/CURRENT/JSONL وروابط PAGE/UI/TEST الجديدة؛ لا Python validator الكامل أو كل الاعتماديات لعدم checkout. 12 VISUAL_NOT_TESTED، لا PHP/DB/HTTP/browser/mail أو slug DB حي. docs فقط، STATE التالي catalog storefront.

## A08-N08c — Storefront catalog PAGE/UI contracts
2026-12-03 UTC | parent `44c54f22998a89bbfa4046fd4eef014fac50d1c6` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 5 PAGE/60 UI-ELEMENT/16 VIEW evidence (6 PENDING→PARTIAL)، 2 TEST PENDING، U40–U43، [الدليل](05-pages/storefront-catalog-ui-map.md). تحقق JS جزئي 1153 سجلًا في تسعة أجزاء مرجعية/معدلة؛ IDs/aliases/required fields/CURRENT/JSONL وروابط PAGE/UI/TEST الجديدة؛ لا Python validator الكامل أو كل الاعتماديات لعدم checkout. 60 VISUAL_NOT_TESTED، لا PHP/DB/HTTP/browser/payment/notify. docs فقط؛ STATE التالي cart/checkout.

## A08-N08d — Storefront cart and checkout PAGE/UI contracts
2026-12-03 UTC | parent `16b993283bacf9341a105d6375036e490940806c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 3 PAGE/55 UI-ELEMENT/8 VIEW evidence، 2 TEST PENDING، U44/U45. [الدليل](05-pages/storefront-cart-checkout-ui-map.md). تحقق JS جزئي 1246 سجلًا في 11 جزءًا مرجعيًا/معدلًا؛ IDs/aliases/required fields/CURRENT/JSONL وروابط PAGE/UI/TEST الجديدة؛ لا Python validator الكامل أو كل الاعتماديات لعدم checkout. 36 VISUAL_NOT_TESTED، لا PHP/DB/HTTP/browser/payment. docs فقط؛ STATE التالي deposit/payment templates N08d2.

## A08-N08d2 — wallet funding, deposit history and gateway UI
2026-12-03 UTC | parent `1d4a81a10ac1a7095eb11d2f7836f41b292863b3` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 6 PAGE/59 UI-ELEMENT/30 VIEW evidence (4 PENDING→PARTIAL)، 2 TEST PENDING، U46–U48. [الدليل](05-pages/wallet-deposit-payment-ui-map.md). تحقق JS جزئي 1380 سجلًا؛ IDs/aliases/required fields/CURRENT/JSONL وروابط PAGE/UI/TEST الجديدة؛ لا Python validator الكامل أو كل الاعتماديات لعدم checkout. 36 base VISUAL_NOT_TESTED + conditional gateway variants؛ no PHP/DB/HTTP/browser/payment/SDK calls. docs فقط؛ STATE التالي marketplace.

## A08-N08e — public marketplace UI
2026-12-03 UTC | parent `7538606c01d6283eeb436a6cfa191cdf66f04c81` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL / STATIC_ONLY. 2 PAGE/48 UI-ELEMENT/4 VIEW، 2 TEST PENDING، U49–U51. [الدليل](05-pages/storefront-marketplace-ui-map.md). تحقق JS جزئي 405 سجلًا في 5 أجزاء معدلة؛ IDs/aliases/required fields/CURRENT/JSONL وروابط UI/TEST الجديدة داخل الأجزاء. لا Python validator الكامل أو تحقق كامل من PAGE dependencies أو كل shards. 24 VISUAL_NOT_TESTED؛ لا PHP/DB/browser/HTTP/offer/chat/payment. docs فقط؛ التالي N08e2.

## A08-N08e2 — seller listings create/edit/list/SEO UI
2026-12-03 UTC | parent `b2a774ccaec6c3b4e8d2fdc0d599e44a853ef249` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL / STATIC_ONLY. 4 PAGE/64 UI-ELEMENT/8 VIEW، 2 TEST PENDING، U52–U54. [الدليل](05-pages/customer-marketplace-listings-ui-map.md). تحقق JS جزئي 327 سجلًا في 4 أجزاء معدلة؛ IDs/aliases/required fields/CURRENT/JSONL وروابط UI/TEST داخل الأجزاء؛ PAGE route/DB verified previously/targeted IDs، no full validator/all shards. 48 VISUAL_NOT_TESTED؛ no PHP/DB/browser/HTTP/upload. docs فقط؛ التالي N08e3.

## A08-N08e3a — customer marketplace purchase history and delivery UI
2026-12-03 UTC | parent `28b9ca11cf93012a9ac1bbb6a0fb0955d9cff13f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/21 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U55/U56 وتوسعة U06/S26/S32/S35. [الدليل](05-pages/customer-marketplace-purchases-ui-map.md). تحقق JS جزئي 386 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live delivery. docs فقط؛ التالي N08e3b.

## A08-N08e3b — marketplace offers list and actions
2026-12-03 UTC | parent `13de38d894cf4762249e9e3040bd01dcc7d32365` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/50 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U57/U58 وتوسعة S25. [الدليل](05-pages/customer-marketplace-offers-ui-map.md). تحقق JS جزئي 438 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views. لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live offer/chat/payment. docs فقط؛ التالي N08e3c.

## A08-N08e3c — marketplace conversation and lock UI
2026-12-03 UTC | parent `52098faced28e05051ba72138f5173b02aa14eb5` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/45 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U59–U61 وتوسعة S25/S32/S35/U06. [الدليل](05-pages/customer-marketplace-chat-ui-map.md). تحقق JS جزئي 391 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views. لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live broadcast/notification/lock. docs فقط؛ التالي N08e3d.

## A08-N08e3d — marketplace payment and quote UI
2026-12-03 UTC | parent `30305f82e43361380bd4ad6212739fa597ced2c2` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/43 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U62–U64 وتوسعة S25/S26/S32/F05/F11. [الدليل](05-pages/customer-marketplace-payment-ui-map.md). تحقق JS جزئي 536 سجلًا في 6 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live payment. docs فقط؛ التالي N08f1 profile/account.

## A08-N08f1 — customer account profile/password
2026-12-03 UTC | parent `5b36a55a1569cc736865f4090a92e895623129d5` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 2 PAGE/41 UI-ELEMENT/7 VIEW (1 empty)، 1 TEST PENDING، U65–U67 وتوسعة S17/S07/M15. [الدليل](05-pages/customer-account-profile-password-ui-map.md). تحقق JS جزئي 574 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 24 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live account/upload/notification. docs فقط؛ التالي N08f2.

## A08-N08f2 — customer notification preferences
2026-12-03 UTC | parent `9e7738042aa50ff5341aac54484ce644d61884b9` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/29 UI-ELEMENT/3 VIEW، 1 TEST PENDING، U68–U70 وتوسعة S34/M02/M53. [الدليل](05-pages/customer-notification-preferences-ui-map.md). تحقق JS جزئي 605 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live notifications. docs فقط؛ التالي N08f3.

## A08-N08f3 — customer KYC submission/history
2026-12-03 UTC | parent `2821d6d828484bd214dcda83e7fa80646ff966da` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 2 PAGE/51 UI-ELEMENT/5 VIEW، 1 TEST PENDING، U71–U73 وتوسعة S13–S16. [الدليل](05-pages/customer-kyc-ui-map.md). تحقق JS جزئي 659 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 24 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live KYC documents. docs فقط؛ التالي N08f4.

## A08-N08f4 — customer two-factor settings
2026-12-03 UTC | parent `ed89f7f332bc7fbf0a632ee053137802ff5ceca9` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/39 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U74–U76 وتوسعة S09/M11/S07. [الدليل](05-pages/customer-two-factor-ui-map.md). تحقق JS جزئي 700 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live account/QR/secret. docs فقط؛ التالي N08g1.

## A08-N08g1 — customer support ticket list/create
2026-12-03 UTC | parent `b68024dcde14e0d3fb8519f2914b357579bb7257` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 2 PAGE/40 UI-ELEMENT/4 VIEW، 1 TEST PENDING، U77–U79 وتوسعة S30/S31. [الدليل](05-pages/customer-support-ticket-list-create-ui-map.md). تحقق JS جزئي 743 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 24 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live ticket/upload/notification. docs فقط؛ التالي N08g2.

## A08-N08g2 — customer support ticket conversation
2026-12-03 UTC | parent `286e02f6799fb5fde692697c871dd1770f5ef967` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/56 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U80–U82 وتوسعة S30/S31/A05-S01. [الدليل](05-pages/customer-support-ticket-conversation-ui-map.md). تحقق JS جزئي 801 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live ticket/file/notification. docs فقط؛ التالي N08h1.

## A08-N08h1 — customer transaction ledger
2026-12-04 UTC | parent `f2ef98bbb7336e788f5dce78b8a68d72e2d7f6f8` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/45 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U83–U85 وتوسعة F02/F03/F07/F18. [الدليل](05-pages/customer-transaction-ledger-ui-map.md). تحقق JS جزئي 848 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/live financial action. docs فقط؛ التالي N08h2.

## A08-N08h2 — customer API key and remaining view inventory
2026-12-04 UTC | parent `34fe417a7748c42b0170cd2e544bf083435275f2` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE/26 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U86–U88 وتوسعة S19/M11. [الدليل](05-pages/customer-api-key-ui-map.md). جرد registry 433 VIEW منها 351 PARTIAL و82 PENDING بعد الدفعة، 41 PAGE و443 FILE PARTIAL؛ لا مقام نهائي أو إغلاق A08. تحقق JS جزئي 876 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/credentials/token. docs فقط؛ التالي N08h3.

## A08-N08h3 — customer product collection legacy templates
2026-12-04 UTC | parent `533de2075f6b3840845cace90167f9c6f3f32b7a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 1 PAGE legacy/unconfirmed/34 UI-ELEMENT/2 VIEW، 1 TEST PENDING، U89–U91 وتوسعة M55. [الدليل](05-pages/customer-product-collection-ui-map.md). 433 VIEW منها 353 PARTIAL و80 PENDING، 42 PAGE PARTIAL؛ لا إغلاق A08. تحقق JS جزئي 903 سجلًا في 5 أجزاء معدلة: required fields/IDs/aliases/CURRENT/JSONL وUI/TEST dependencies وPAGE route/views/DB عبر table-01؛ لا Python validator الكامل أو كل shards/links لعدم checkout. 12 VISUAL_NOT_TESTED مشروطة بالإتاحة؛ no PHP/DB/HTTP/browser/live remove/buy. docs فقط؛ التالي N09a.

## A08-N09a — verification and legacy auth PAGE/UI
2026-12-04 UTC | parent `cd151c6ceac09a05f15a761916d19f13f27e3f96` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 5 PAGE (2 legacy)/56 UI-ELEMENT/10 VIEW PENDING→PARTIAL، 2 TEST PENDING، U92–U94 وتوسعة S07/S11؛ 36 VISUAL_NOT_TESTED و24 BLOCKED_RENDER؛ لا تشغيل PHP/DB/HTTP/browser أو حساب/رسائل. [الدليل](05-pages/storefront-verification-ui-map.md). تحقق JS جزئي 1432 سجلًا في 12 جزءًا مقروءًا/مضافًا: JSONL/required fields/IDs/aliases/CURRENT وحل اعتماديات العناصر الجديدة وVIEW المحدّثة. لم ينفذ Python validator الكامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09b.

## A08-N09b — storefront blog
2026-12-04 UTC | parent `734300529ab928030fc957fe3a4cf4de6e8fea36` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 2 PAGE/44 UI-ELEMENT/4 VIEW PENDING→PARTIAL، 1 FEATURE، 2 TEST PENDING، U95–U99 وتوسعة U22/U23؛ 24 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/share. [الدليل](05-pages/storefront-blog-ui-map.md). تحقق JS جزئي 669 سجلًا في 8 جزءًا مقروءًا: required fields/JSONL/IDs/aliases/CURRENT وحل اعتماديات العناصر الجديدة وVIEW المحدثة ضمن الأجزاء المقروءة. لم ينفذ Python validator الكامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09c.

## A08-N09c — storefront errors and maintenance
2026-12-04 UTC | parent `842bcf5da89d1692e27a6eb2c0b9d40f3b48737c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 6 PAGE/41 UI-ELEMENT/20 VIEW PENDING→PARTIAL، 2 TEST PENDING، U100–U104 وتوسعة M01؛ 72 VISUAL_NOT_TESTED؛ no PHP/DB/HTTP/browser/maintenance toggle/callback. [الدليل](05-pages/storefront-error-maintenance-ui-map.md). تحقق JS جزئي 847 سجلًا في 10 أجزاء: JSONL/required fields/IDs/aliases/CURRENT وحل اعتماديات العناصر الجديدة وVIEW المحدّثة. لم ينفذ Python validator الكامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09d.

## A08-N09d — admin blog registry reconciliation
2026-12-04 UTC | parent `70b1957929c92ed80ad089eb2baacfbddbbaa9fb` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 7 PAGE/217 UI-ELEMENT/7 VIEW PENDING→PARTIAL، 2 TEST PENDING وتحديث 5 TEST موجودة، U105–U108 وتوسعات U21/U22/U24/D06/U97؛ 84 VISUAL_NOT_TESTED السابقة؛ no PHP/DB/HTTP/browser. [الدليل](05-pages/admin-blog-map.md). تحقق JS جزئي 824 سجلًا في 10 أجزاء: JSONL/required fields/IDs/aliases/CURRENT واعتماديات السجلات الجديدة/VIEW المحدثة ضمن النطاق. لم ينفذ Python validator الكامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09e.

## A08-N09e1 — legacy admin templates and demo banner
2026-12-04 UTC | parent `409752db89f62f103bdd6a0005a099329ced4f1c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL / STATIC_ONLY. 3 VIEW PENDING→PARTIAL، 41 UI-ELEMENT، 1 TEST PENDING، U109–U110 وتوسعة U06؛ لا PAGE جديدة؛ 2 BLOCKED_RENDER و1 VISUAL_NOT_TESTED. [الدليل](05-pages/admin-legacy-layout-map.md). تحقق JS جزئي 362 سجلًا في أربعة أجزاء: JSONL/required fields/IDs/aliases/CURRENT وdependencies للعناصر الجديدة/المحدثة؛ لم ينفذ Python validator الكامل أو باقي shards/links لعدم checkout. docs فقط؛ التالي N09e2.

## A08-N09e2 — admin header and dashboard partials
2026-12-04 UTC | parent `af4d78649c7e2c076dcdb3f79ff2c76e9e9faa3f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` ثابت. PARTIAL/STATIC_ONLY. 6 VIEW PENDING→PARTIAL، 148 UI-ELEMENT، 2 TEST PENDING، U111–U114 وتوسعة F15/S01/S34؛ 72 VISUAL_NOT_TESTED لمكونات لا صفحات. [الدليل](05-pages/admin-header-dashboard-partials-map.md). تحقق JS جزئي 1226 سجلًا في عشرة أجزاء بعد التغيير: JSONL/required fields/IDs/aliases/CURRENT واعتماديات السجلات الجديدة/المحدثة؛ لا Python validator كامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09f1.

## A08-N09f1 — shared mail, cookie and auth background
2026-12-04 UTC | parent `40421fba19453faad1a78960783feb239d4f349f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/STATIC_ONLY. 5 VIEW PENDING→PARTIAL، 39 UI-ELEMENT، 2 TEST PENDING، U115–U116 وتوسعة M17/M18/U25؛ VIEW PENDING=25. [الدليل](05-pages/shared-mail-cookie-auth-background-map.md). تحقق JS جزئي 1226 سجلًا في عشرة أجزاء بعد التغيير: JSONL/required fields/IDs/aliases/CURRENT واعتماديات السجلات الجديدة/المحدثة؛ لا Python validator كامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09f2.

## A08-N09f2 — shared feedback, preloader, navigation and notifications
2026-12-04 UTC | parent `a4767bb409252412ba946e3a1542ab0c53625237` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/STATIC_ONLY. 11 VIEW PENDING→PARTIAL، 104 UI-ELEMENT، 3 TEST PENDING، U117–U118 وتوسعة A02-UI02/S33/S34/S35؛ VIEW PENDING=14. [الدليل](05-pages/shared-feedback-navigation-notification-map.md). تحقق JS جزئي 1333 سجلًا في 11 جزءًا بعد التغيير: JSONL/required fields/IDs/aliases/CURRENT واعتماديات السجلات الجديدة/المحدثة؛ لا Python validator كامل أو كل shards/links لعدم checkout. docs فقط؛ التالي N09g1.

## A00-R01 — مراجعة الحوكمة مع حفظ نقطة A08
2026-12-04 UTC | parent `a4767bb409252412ba946e3a1542ab0c53625237` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. أضيف فاحص حوكمة offline ونتائج [COVERAGE](14-audit/COVERAGE.md)، GOV-01 في السجل النشط، TEST-MATRIX وA00-D01. صحح رابط واحد في RUNTIME دون تعديل التطبيق. validate_docs:3974 سجلًا/0errors/60warnings بعد إضافة GOV-01؛ link check:1185/0missing (قبل مصالحة A08-N09f2) بعد إضافة إحالة الدليل. last_batch/current_unit/next_action لم تتغير. A00 PARTIAL؛ anchors/external/reader/runtime لم تختبر. التراجع بعكس التزام التوثيق فقط؛ لا نشر.

مصالحة A00-R01 قبل الحفظ: أحدث parent `772dc69f9131a0e16166b28cf1650bbc8df71367` أضاف A08-N09f2؛ حُفظت جميع إضافاته ونقطة الاستئناف الأحدث دون تغيير. نتائج الفحص النهائي بعد المصالحة أدناه في commit؛ أرقام3973/3974 لقطات ما قبل/بعد إضافتنا على الأب السابق وليست عداد HEAD المتحرك.
التحقق النهائي A00-R01 بعد المصالحة: registry=4081؛ local inline links=1191 و0missing؛ validate_docs صفر أخطاء.

## A08-N09g1 — API docs authentication, categories, campaign, sidebar
2026-12-04 UTC | parent `019e553a352feaee76a8d50f7d5a960cd20a130d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/STATIC_ONLY. مصالحة A00-R01 مع الحفاظ على نتائجه. 8 VIEW PENDING→PARTIAL، 234 UI-ELEMENT، 2 TEST PENDING، U119–U121؛ 6 VIEW متبقية. تحديث dependencies لقسمي docx. [الدليل](05-pages/storefront-api-docs-auth-catalog-map.md). تحقق JS جزئي 535 سجلًا في ثلاثة أجزاء سابقة + الجديد: required fields/IDs/aliases/CURRENT/dependencies الجديدة؛ لا Python validator أو جميع الروابط/السجلات. docs فقط؛ التالي N09g2.

## A08-N09g2 — API documentation cards, topups, orders
2026-12-04 UTC | parent `f3925a990a5d9bd241ad6d543f7d590459c70882` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/STATIC_ONLY. 6 VIEW PENDING→PARTIAL، 36 section instances، 1190 UI-ELEMENT، 2 TEST PENDING، U122–U124؛ آخر 6 VIEW من cursor. [الدليل](05-pages/storefront-api-docs-orders-map.md). تحقق JS جزئي 1934 سجلًا في أربعة أجزاء سابقة + الأجزاء الجديدة: required fields/IDs/aliases/CURRENT/dependencies الجديدة؛ لا Python validator أو كل الروابط والسجل. docs فقط؛ التالي A08-N10 لمصالحة قبول المرحلة.

## A01-R01 — جرد Git الكامل وإثبات فروق المصدر
2026-12-04 UTC | parent `019e553a352feaee76a8d50f7d5a960cd20a130d` | baseline d166a513/target b405dd91/observed55e28659 ثابتة. أضيف source_inventory.py، baseline CSV.gz و48/12delta ومرشحو رموز app PHP وقياسات JSON. [FILE-CATALOG](02-architecture/FILE-CATALOG.md) يحدد مقامات54283/54320/54324 وحدود الأسطر/الرموز؛ حدّث TREE الأربعة في السجل دون رفعها VERIFIED، وSOURCE-DELTA/COVERAGE/TEST-MATRIX/MASTER-INDEX. لا تعديل التطبيق/STATE أو نشر؛ A01 PARTIAL. ثلاث فحوص جرد وإعادة بناء وCSV ناجحة؛ لا PHP/DB/HTTP/browser. التراجع بعكس التزام docs فقط.

مصالحة A01-R01: الأب الفعلي عند الحفظ `2e4363b49ae5abb6ddf84c09a931c0a5bf5a7bc9` (راجع SHA الكامل بـgit rev-parse HEAD؛ التوثيق السابق019e هو رأس القياس)؛ احتفظت دفعتا A08-N09g1/g2 ونقطة الاستئناف دون تعديل.
فحص A01-R01 النهائي: 5509 سجلًا،validate_docs FAIL بخطأ واحد موروث empty next action؛ 1218 رابط ملفات محليًا دون هدف مفقود؛ STATE مطابق للأب حرفيًا.

A00-D02 مكتشفة بعد مصالحة parent2e4363b4: next_action.source_paths فارغة في A08-N10؛ validate_docs FAIL/1error و89warnings. لم تغيّر نقطة الاستئناف امتثالًا لتفويض المراجعة؛ لا إغلاق ولا الادعاء بأن HEAD الجديد اجتاز الفحص. نجاح A00-R01 عند parent772dc تاريخي صحيح. حفظ A01 يحتوي الدليل والفجوة؛ لا تمرير مصطنع للفاحص.

## A02-R01 — إعادة تحقق المخزون وتصحيح وصف الموديل
2026-12-04 UTC | parent `cb6d485ec6632f953433b362c74d5047cd77f3ee` | source baseline/target/observed ثابتة. card_stock_source.py يقبلSHA/output لحماية التاريخ؛ أضيفت3نتائجJSON منفصلة،21/21assertions مصدريةناجحة (7فريدة)،305appPHP/نسخة. صُحح وصفOrderDetail فيM02 إلىcode=array، لاinfo؛ دليلExcel transaction أعيد التحقق منه. حدثت3FILE أدلةإضافية وTEST-MATRIX/COVERAGE/KNOWN-ISSUES. A02 PARTIAL؛ no runtime؛validate_docsFAIL الموروثA00-D02. STATE مطابق للأب؛ لا تطبيق/DB/نشر.

## A08-N10 — acceptance reconciliation
2026-12-04 UTC | parent `897ad8ec165aa829a810d68fc0220a780ac9cb93` | measured `cb6d485ec6632f953433b362c74d5047cd77f3ee` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/NOT_ACCEPTED. 433/433 VIEW exact path، 394 CURRENT/39 غير CURRENT، 62 PAGE، 2991 UI-ELEMENT، 624 ENDPOINT، 170 TEST، 1900 assets. حفظ قائمة next_action الفعلية 39 مسارًا (A00-D02 structural fix; full validator pending). تحقق جزئي من JSONL والمقامات والـtree/state، لا full Python validator ولا browser/API/DB. مصالحة أحدث A02-R01 دون استبدال نتائجه. [الدليل](14-audit/A08-ACCEPTANCE-RECONCILIATION.md). التالي A08-N10b.

## A03-R01 — إعادة تحقق محددة: التسعير والتحقق من خدمات البطاقة والشحن
2026-12-04 UTC | parent `897ad8ec165aa829a810d68fc0220a780ac9cb93` | source target/observed ثابتة. [الدليل](04-modules/controllers/admin-card-service.md)،machineJSON،TEST-MATRIX/COVERAGE ومعرفSCOPE:CARDS-CATALOGالقائم. 4PASS_STATIC/4ملفات؛ لاruntime أوإغلاق. فحصالتوثيقexit=1 و1errors،89warnings؛ لاSTATE/تطبيق/DB/نشر. التراجع بعكسdocscommit فقط.

مصالحةA03-R01: parentالفعلي `d6de864219041e943b31253683ffd90bd98c7df5`؛ A00-D02صححهاالتحليلالجاري،validate_docsPASS/5509records/0errors/89warnings. أضيفتإحالةالإغلاقإلىKNOWN-ISSUES/GOV-01/COVERAGE/TEST-MATRIX دونتعديلSTATE.

## A04-R01 — إعادة تحقق محددة: عقود API المحلية للطلب والدفع
2026-12-04 UTC | parent `a016cf85ce9978655af824efda7115e08578b731` | source target/observed ثابتة. [الدليل](07-scenarios/business/order-creation-payment.md)،machineJSON،TEST-MATRIX/COVERAGE ومعرفSCOPE:CARDS-ORDERالقائم. 2PASS_STATIC/2ملفات؛ لاruntime أوإغلاق. فحصالتوثيقexit=0 و0errors،89warnings؛ لاSTATE/تطبيق/DB/نشر. التراجع بعكسdocscommit فقط.

## A05-R01 — إعادة تحقق محددة: فصل الدفع وتفعيل الوحدة عن تنفيذ المزود
2026-12-04 UTC | parent `f50457df7242e1b84550f11f36e9cbeb9f56a8ee` | source target/observed ثابتة. [الدليل](10-integrations/topup-provider-readiness.md)،machineJSON،TEST-MATRIX/COVERAGE ومعرفT5-AUDIT-GAPSالقائم. 3PASS_STATIC/3ملفات؛ لاruntime أوإغلاق. فحصالتوثيقexit=0 و0errors،89warnings؛ لاSTATE/تطبيق/DB/نشر. التراجع بعكسdocscommit فقط.

## A06-R01 — إعادة تحقق محددة: ترتيب آثار الرصيد والإيداع ودفتر الحركات
2026-12-04 UTC | parent `c4b979153116ecd4441123fbad5048ef9e0fb5c6` | source target/observed ثابتة. [الدليل](07-scenarios/business/wallet-funding-ledger.md)،machineJSON،TEST-MATRIX/COVERAGE ومعرفT5-AUDIT-GAPSالقائم. 3PASS_STATIC/2ملفات؛ لاruntime أوإغلاق. فحصالتوثيقexit=0 و0errors،89warnings؛ لاSTATE/تطبيق/DB/نشر. التراجع بعكسdocscommit فقط.

## A07-R01 — إعادة تحقق محددة: سياسة الصلاحيات وحدود CSRF من المصدر
2026-12-04 UTC | parent `7a9a85b3968f88fbfa59d6dec6fb656ee577800a` | source target/observed ثابتة. [الدليل](11-security/PERMISSIONS.md)،machineJSON،TEST-MATRIX/COVERAGE ومعرفT5-AUDIT-GAPSالقائم. 2PASS_STATIC/2ملفات؛ لاruntime أوإغلاق. فحصالتوثيقexit=0 و0errors،89warnings؛ لاSTATE/تطبيق/DB/نشر. التراجع بعكسdocscommit فقط.

## A00–A07-R01-SUMMARY — جدولالقبولوالأدلة
2026-12-04 UTC | parent `cbc3c7c2dca18fd463cde9022db522bf127546e3` | target/observed ثابتان. أضيفالجدولالمطلوبفيCOVERAGE معالمقاماتالمثبتة/المجهولة،عددالعينةالمراجعة،المشكلاتوالاختباراتوالموانعوالحالاتوروابط8التزامات. أضيف26سجلtest-plan للنتائجoffline فيالسجلالنفسه (statusPARTIAL/test_resultمستقل)،والقياساتالمشتقةوMASTER-INDEX/TEST-MATRIX.35PASS_STATIC/0FAIL_STATIC،صفرapp runtime؛جميعA00–A07PARTIAL. لاتعديلSTATE/تطبيق/DB/إعدادات/نشر.
فحصالجدولالنهائي:5535سجلًا،0errors/89warnings؛1302رابطملفمحليinline دونهدفمفقود،STATEمطابقللأب؛anchorsوالروابطالخارجيةومراجعةالمعنىليستنتائجPASS.

## A08-N10b1 — root/admin view freshness reconciliation
2026-12-04 UTC | parent `fe3d72a7d9d64abbf2e27b2d171d8d0ac1424411` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | PARTIAL/STATIC_ONLY. 13 VIEW UNRECONCILED→CURRENT (blob exact baseline/target/observed؛ مراجعة المصدر والدليل)، 407 CURRENT/24 UNRECONCILED/2 STALE؛ لا تغيير status أو PAGE/UI/TEST، ولا مشكلة جديدة. [الدليل](14-audit/A08-VIEW-FRESHNESS-RECONCILIATION.md). تحقق JS جزئي من 433 VIEW وcursor؛ full Python/links/runtime NOT_RUN هنا. الحفاظ على مراجعات A00–A07 الأحدث؛ التالي N10b2.

## A08-N10b2 — customer layout/partials freshness reconciliation
2026-12-04 UTC | parent `64a5fa138c028933141af032333c975f286eab93` | target/observed ثابتان. 12 VIEW reviewed؛ 11 UNRECONCILED→CURRENT، Dark app فرق stylesheet مؤكد ويبقى STALE. 418 CURRENT/13 UNRECONCILED/2 STALE، كلها PARTIAL. [الدليل](14-audit/A08-VIEW-FRESHNESS-RECONCILIATION.md). تحقق JS محصور في 433 VIEW وcursor، full Python validator/cross-registry/links/runtime NOT_RUN. لا تغيير تطبيق/DB/نشر أو PAGE/UI/TEST. التالي N10b3. التراجع بعكس docs commit فقط.

## A08-N10b3 — dashboards/payout/light view freshness reconciliation
2026-12-04 UTC | parent `37466f93ef262f211ecf01c79d911faef753d21d` | target/observed ثابتان. 14 VIEW reviewed؛ 13 UNRECONCILED→CURRENT، Light style delta confirmed ويبقى STALE مع Dark app. 431 CURRENT/0 UNRECONCILED/2 STALE، كلها PARTIAL؛ لا إغلاق A08. [الدليل](14-audit/A08-VIEW-FRESHNESS-RECONCILIATION.md). قراءة observed mobile CSS، cross-registry/links/full Python/runtime NOT_RUN؛ تحقق JS محصور في 433 VIEW وcursor. لا تعديل تطبيق/DB/نشر أو PAGE/UI/TEST. التالي N10c؛ التراجع بعكس docs commit فقط.

## A08-N10c — asset delta and view freshness consistency
2026-12-04 UTC | parent `1d43689000c3a6bab1c33761d89fbe3a3a94ba85` | target/observed ثابتان. light main.js L71 only dotsEach، mobile CSS/locale selectors ومستهلكو 6 أقسام؛ 3 FILE updated. 433 VIEW tree comparison كشف 3 CURRENT ذات observed delta، صححت إلى STALE: 428 CURRENT/5 STALE؛ لا تغيير status. 164 CSS/JS directory inventory (115 min suffix؛ 11 FILE matched). [الأثر](06-components/IMPACT-MATRIX.md)، [المصالحة](14-audit/A08-ACCEPTANCE-RECONCILIATION.md). JS scoped validation فقط؛ Python/full links/registry/runtime NOT_RUN. لا تطبيق/DB/نشر. التالي N10d؛ rollback docs commit only.

## A08-N10d — CSS/JS path inventory and admin custom assets
2026-12-04 UTC | parent `8505a809246664dd6488436e62cccb70ec19b1fb` | 153 FILE جديدة، 164/164 CSS/JS path inventory، 48 PARTIAL/116 PENDING؛ 4 custom assets و15 headers وdirect asset refs في 3 VIEW، U125/U126؛ tests NOT_RUN. [الدليل](06-components/IMPACT-MATRIX.md)، [القبول](14-audit/A08-ACCEPTANCE-RECONCILIATION.md). JS scoped 1029 FILE/VIEW؛ full Python/cross-registry/runtime NOT_RUN (DNS/connector call limit). لا تطبيق/DB/نشر. التالي N10e؛ rollback docs commit only.

## A02-R02 — تنفيذ معالجات تحديد المخزون وتدقيق اعتماد HSCore
2026-12-04 UTC | parent `1d43689000c3a6bab1c33761d89fbe3a3a94ba85` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. أضيف card_stock_selection_unit.cjs ونتيجتاJSON؛ معالجاتL455–510 وHSCore.select الأصلية داخلNode،بدائلعقودمحليةدونشبكة. لكلSHA7PASS_UNIT_JS/4FAIL_UNIT_JS (exit1)،22تنفيذًا من11حالة. [الدليل](05-pages/admin-card-code-list.md) يوضح مسار تعويضHSCore وحدودالاختبارومحاولةChromiumالمحجوبة؛حدّثA08-U29بدونمعرفمكرر،TEST-MATRIXوالسجل:اختبارقائمPARTIAL وFILEجزئي للـtheme وVIEW evidence. STATEمحفوظ؛لاتطبيق/DB/نشرأومعاملةحقيقية.

مصالحة A02-R02 قبل الحفظ: parent الفعلي `8505a809246664dd6488436e62cccb70ec19b1fb`؛ احتُفظت إضافات A08-N10c وSTATE حرفيًا. فحص التوثيق:5536سجلًا/0errors/90warnings؛1335هدف رابط محلي دون مفقود. إخفاقات الوحدة تبقى FAIL ولا تمنع حفظ الأدلة، لكنها تمنع اعتماد الاختبار أو إغلاق المرحلة.

مصالحة A02-R02 النهائية مع parent `f2cd0b20abb82d886f459d4369c3aaaf27f28333`: رفض حفظ الفرع على الأب8505 بعد وصولA08-N10d؛ أعيدت القراءة والمصالحة. FILE theme كان قد أضيف في جردA08، فدُمج دليلHSCore في السجل نفسه دون تكرار؛ بقيت جميع153إضافة للجرد. validator:5688records/0errors/90warnings؛ STATE الجديدA08-N10e محفوظ. أرقام5536 أعلاه لقطة قبل هذه المصالحة.

## A02-R03 — حل مراجع النطاق واستكمال اعتمادات المخزون
2026-12-04 UTC | parent `266a70b83503147adac4d296cd1c2076a43617ad` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | baseline/observed ثابتان. [الدليل](06-components/backend/card-code-csv-dependencies.md) وstock_dependency_source.py و3JSON للهوية/القبل/البعد. aliasان لـSCOPEقائم حلا21إحالةفي20سجلًا معحفظالأصل؛10edgesناقص أضيفتمنالكود،14علاقةمطلوبةو17PASS_SOURCE_GRAPH بعدالمصالحة. خمسةملفات أساسيةمطابقةللنسخالثلاث وحدّثتأدلتهاوفصلتالمراجعالتاريخيةعنruntime؛لا إغلاقأوترقيةVERIFIED. أضيف سجل TEST إلى السجل الموحد؛A02-R02 يبقىقبولهجزئيًافاشلًا. لاSTATE/تطبيق/DB/نشر.
فحص A02-R03:5689records/0errors/81warnings؛1354رابطملفاتمحليًا دونمفقود. عددالتحذيراتلايعادلنسبةاكتمال؛لمتُحذففجواتالاختباراتأوالاعتمادياتالديناميكية. اختبارgraph17PASSوحدةJSR02تبقىفاشلةفيحدودها.

## A08-N10e — admin runtime libraries and shared headers
2026-12-04 UTC | parent `29138182b0ff78c49c31a282bc9e08a915664134` | 23 asset evidence updates، 59 PARTIAL/105 PENDING من 164؛ 10 source/targeted scan +13 headers، 11 direct consumer refs؛ U127/U128 conditional، test NOT_RUN. [الدليل](06-components/IMPACT-MATRIX.md). JS scoped 1029 FILE/VIEW؛ full Python/cross-registry/browser/runtime NOT_RUN. لا تطبيق/DB/نشر. التالي N10f؛ rollback docs commit only.

## A08-N10f — admin theme forms and payment assets
2026-12-04 UTC | parent `69d82f66a71a933e39c638cf8d5059418d5a99a7` | 14 FILE updated، 67 PARTIAL/97 PENDING من164؛ 16 direct refs؛ 2 exact duplicate pairs؛ U129/U130 conditional، tests NOT_RUN. [الدليل](06-components/IMPACT-MATRIX.md). JS scoped 1029 FILE/VIEW؛ Python/full cross-registry/runtime NOT_RUN. لا تطبيق/DB/نشر. التالي N10g.

## A08-N10g — library headers, admin search, CMS and exact asset duplicate groups
2026-12-04 UTC | parent `0429507774cd78a84ce1237014ca9560163f060f` | 28 direct asset evidence، 6 inherited، 24 direct refs، 36 duplicate groups/124 unique blobs؛ 97 PARTIAL/67 PENDING من164؛ U131/U132 conditional. [الدليل](06-components/IMPACT-MATRIX.md). JS scoped 1029 FILE/VIEW؛ full Python/cross-registry/runtime NOT_RUN. لا تطبيق/DB/نشر. التالي N10h.

## A08-N10h — storefront theme asset evidence
2026-12-04 UTC | parent `eddb96a72c375ab7ff7eb2070a36c2f1acd51cba` | 37 direct scans، 32 inherited، 55 theme references؛ 164 PARTIAL/0 PENDING؛ U133/U134 conditional. JS scoped 1029 FILE/VIEW؛ full Python/cross-registry/runtime NOT_RUN. [الدليل](06-components/IMPACT-MATRIX.md). لا تطبيق/DB/نشر. التالي N10i.


### A08-N10i — asset freshness reconciliation
2026-12-04 UTC | 164/164 target CSS/JS PARTIAL؛ CURRENT=163، STALE=1؛ 114 freshness updates؛ classification candidates only؛ helper resolver source confirmed؛ conditional callers/VIEW/PAGE/UI/graph/runtime unresolved. [الدليل](06-components/IMPACT-MATRIX.md). JS scoped 596 FILE؛ full Python NOT_RUN؛ لا إغلاق A08؛ N10j.


### A08-N10j — CMS and shared layout dependencies
2026-12-04 UTC | 12 VIEW source reads، 35 new edges/30 existing، 433 VIEW (empty 83→82, unresolved 51)، 62 PAGE/154 direct linked VIEW؛ U135/U136 conditional source findings؛ U132 two proven consumers. [الدليل](06-components/IMPACT-MATRIX.md). Special assets global reachability unknown؛ UI denominator not closed؛ JS scoped 1089 records/full Python NOT_RUN؛ A08 PARTIAL؛ next N10k.


### A08-N10k — CMS and settings page identities
A08-N10k: 13 source-backed PAGE (9 CMS +4 settings), PAGE 62→75/admin 7→20; 24 initial UI-ELEMENT, 34 source ROUTE dependencies; all 27 prior UI shards scanned for matching source paths, no match for 13; legacy 35 preserved; full UI/role/route/visual/runtime acceptance open; full Python NOT_RUN. [الدليل](05-pages/admin-support-website-map.md).

## A01-R02 — جرد مصدر التثبيت واستكمال هويات البيانات
2026-12-04 UTC | parent `963ab53f7a1ce63790c85b0639e763df3b1e020f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed55e28659 ثابت. أضيفddl_source_census.py و10اختباراتاصطناعيةناجحة وJSONبنيويمنقحدونصفوفSQL.59CREATE/117ALTER/764عمودًا و99قيدًا صريحًا (58PRIMARY/7UNIQUE/33INDEX/1FOREIGN)،57عمودAUTO_INCREMENT؛لاDDLغيرمدعوم. [TABLES](03-database/TABLES.md) يربط11جدولًا ناقصًابعقودالنماذج؛أضيف11DBو125COLUMN/PENDINGفيالسجلنفسه،وألحقتأدلةالجردبالجداولالقائمة؛لاازدواجIDsأوحذفcollections/language_catalog_overrides. D07/D09مازالتجزئية،لاSTATE/تطبيق/DB/نشرأوقراءةبياناتصفوف.

A00-D01 — استكمال تصحيح الإحالات أثناء A01-R02: أُصلحت3روابط محلية فيCHANGELOG بعد اكتشافها فيparent963ab53f (اثنان إلىIMPACT-MATRIX وواحد إلىadmin-support-website-map). كان../يصعدخارجdocs؛لا تغييرمحتوىالتطبيـقأونقطةA08. فحصMarkdown أعيد بعدالتصحيح.
بوابة A01-R02:5863records/0errors/81warnings؛1398هدف ملفاتinline/0missing بعدتصحيح3إحالات. لاPHP/MySQL أوتنفيذDDL؛STATEمطابق للأب.

## A07-R02 — مجال هوية مالك الدور وقيد FK
2026-12-04 UTC | parent `4e5853927b3b02bc95f6350056681d5610275915` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed55e28659 ثابت. [PERMISSIONS](11-security/PERMISSIONS.md) يربطauth:admin/provider/Admin،كتابةrole.user_id،FKroles→users،ومسارcleanupالقائم. أضيفrole_owner_source_contract.py وJSONأدلة؛11مطابقةمصدرية،لكنالعقدFAIL_SOURCE_CONTRACT/exit1. أضيفA07-S39بشروطالمخططوالتكوين،ومقترحواختبارمعزولغيرمنفذ،دونتكرارQ04/S20. حدّثCOLUMNroles.user_id إلىPARTIAL،وأدلةوعلاقات3FILE/DBroles وTESTجديدفيالسجلنفسه. لاتعديلSTATE/تطبيق/DBأوحذفأوقياسفشلحي.
بوابة A07-R02:5864records/0errors/82warnings؛1407هدف ملفاتinline دونمفقود. المصدرFAIL_SOURCE_CONTRACT محفوظ؛لااختبارDBأوحذف،ولا تغييرSTATE.

## A08-N10l1 — Basic Control UI and setting identities
2026-12-04 UTC | parent `6d4957f217fd156a486ccaa58a9511d54204b20e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 26 UI-ELEMENT و23 SETTING؛ 24 إعدادًا متميزًا؛ U137/U138 مصدرية. [الواجهة](05-pages/admin-support-website-map.md) و[الإعدادات](09-settings/control-panel-writers.md). تحقق JS محصور: JSONL modified shards، IDs/required fields/known dependencies/source lines/STATE؛ لا Python كامل أو PHP/DB/browser. لا تعديل تطبيق أو نشر. next N10l2.

## A01-R03 — تاريخ الترحيلات وحدود اختيار الإقلاع
2026-12-04 UTC | parent `3e90f4803f516096cfb036970a93762bfe941702` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa`. [TABLES](03-database/TABLES.md) يستكملD09/M55 دون إعادة كتابة عقودA05 أو مشكلةمكررة:65اسمًا فيjournalالمرفق،59/60/61ملفًا في3SHAs،57مشتركة و8بلا ملفمطابق،واختيارboot2/3/4. قُرئت مساراتboot والمهاجراتالعربية/الكتالوج/المحتوى/collections وهويةobserved وBaseCommand/Migrator/DatabaseMigrationRepository؛ بقيةالملفات جردلغويلاقراءةشاملة. أضيففاحصو10اختباراتاصطناعيةPASS وJSONبأسماءallowlistوبنية فقط،دونصفوفأوقيمبيانات. حُدثتأدلةDB3وINFRA-001 وأضيفTESTواحدPARTIAL؛لا تغييرحالاتcatalog-ddlأوإغلاقمشكلات. A01قبل/بعدPARTIAL؛مخططالمخرجاتوالمستهلكونواختباراتPHP/DB/bootوالترقيةباقية. صولحتدفعةA08-N10l1 عندHEADالأحدث،وملفSTATEمطابقللأب. بوابةالتوثيق5914records/0errors/82warnings،1422هدفملفinline دونمفقودقبلإضافةرابطهذهالفقرة؛لااختبارتطبيقأوتعديلتطبيقأونشر. معرّفالالتزامهوالتزامGitالحامللهذهالدفعة،ولايوضعhashذاتيداخلنفسه.

## A08-N10l2 — CMS page UI contracts
2026-12-04 UTC | parent `e20ed30d130feb195cbc8d70e4a1cdd0a478d11a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 90 UI-ELEMENT في 5 PAGE قائمة؛ U139–U141؛ 60 planned visual combinations reused NOT_RUN. [الدليل](05-pages/admin-support-website-map.md). تحقق JS محصور JSONL/schema/IDs مقابل shard28/known dependencies/STATE؛ لا Python كامل أو PHP/DB/browser؛ لا نقل target أو تعديل تطبيق أو نشر. next N10l3.

## A08-N10l3 — Content and menu UI contracts
2026-12-04 UTC | parent `a46cdd8e515fdb9e9be4c1efc1dedb0a1ef38e29` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 119 UI-ELEMENT في 4 PAGE قائمة؛ 7 menu identities محفوظة؛ U142–U144؛ 48 visual combinations reused NOT_RUN. [الدليل](05-pages/admin-support-website-map.md). تحقق JS محصور JSONL/schema/IDs مقابل shards28/29/known dependencies/STATE؛ لا Python كامل ولا PHP/DB/browser ولا إعادة مقارنة observed blobs. لا تعديل تطبيق أو نشر؛ next N10l4.

## A08-N10l4 — Exchange/App/Settings directory UI
2026-12-04 UTC | parent `7f683fc33b32acbe294b54e991c0ab55d1cc754c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 22 UI-ELEMENT و10 SETTING؛ 3 PAGE قائمة؛ U145–U147؛ API app/config consumer مثبت؛ 36 visual combinations reused NOT_RUN. [الواجهة](05-pages/admin-support-website-map.md) و[الإعدادات](09-settings/control-panel-writers.md). تحقق JS محصور JSONL/schema/IDs مقابل shard28/settings/known dependencies/STATE؛ لا Python كامل/PHP/DB/browser/scheduler أو إعادة مقارنة observed blobs. لا تطبيق أو نشر؛ next N10m1.

## A08-N10m1 — Admin auth PAGE and UI contracts
2026-12-04 UTC | parent `04af41ddea2695ae31764e4a19817a90f451bd70` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 3 PAGE/46 UI-ELEMENT، PAGE 75→78/admin20→23؛ 31 UI shards scan and 6 source blobs matched؛ U148/U149؛ 36 visual combinations reused NOT_RUN. [الدليل](05-pages/admin-auth-batch-02.md). Scoped JS JSONL/schema/identity/deps/source ranges/STATE؛ full Python/PHP/DB/browser NOT_RUN. لا تطبيق/نشر، next N10m2.

## A08-N10m2 — Profile/Dashboard parent PAGE and UI
2026-12-04 UTC | parent `b4df4a6258c22ac6af06a16cd5945cac49dda9ee` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE/110 UI-ELEMENT؛ PAGE 78→80/admin23→25؛ 32 UI shards scan/4 source blobs match/16 routes؛ U150/U151 + U70 extension؛ 24 planned visual reused NOT_RUN. [الدليل](05-pages/admin-route-view-map.md). Scoped JS JSONL/schema/IDs/deps/source range/STATE؛ Python/PHP/DB/browser NOT_RUN. لا تعديل التطبيق/نشر؛ next N10m3.

## A08-N10m3 — dashboard chart response/consumer contracts
2026-12-04 UTC | parent `d7469075fcfe8f98ee9b08153e0bcabe8a3c8377` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 107 existing UI enriched +4 new/5 VIEW/10 routes; 5 source blobs match; F15/U112–U114 evidence extension, no duplicate issues; 60 visual planned reused NOT_RUN. [الدليل](05-pages/admin-header-dashboard-partials-map.md). Scoped JS JSONL/schema/IDs/deps/count، Python/PHP/DB/browser NOT_RUN؛ no application edits؛ next N10m4.

## A08-N10m4 — Staff/role PAGE and UI
2026-12-04 UTC | parent `1b4db372724bb367785182b450d4ba04de920d8f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE/113 UI-ELEMENT؛ PAGE 80→84/admin25→29؛ 33 UI shards scan/5 blobs match/14 distinct routes؛ U152–U154، A07/U07 extensions؛ 48 planned visual reused NOT_RUN. [الدليل](05-pages/admin-route-view-map.md). Scoped JS JSONL/schema/IDs/deps/ranges/STATE؛ Python/PHP/DB/browser NOT_RUN. لا تعديل التطبيق/نشر؛ next N10n1.

## A08-N10n1 — targeted asset reachability
2026-12-04 UTC | parent `351ca0dde04fe6dc8078a73cc27db83c7c2f2355` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 19 VIEW scans، 21 new edges in 10 VIEW، 43 existing/0 unmatched، 5 matched observed blobs. 4 special files unresolved globally, default branch search not exhaustive. [الدليل](06-components/IMPACT-MATRIX.md). No PAGE/UI/issue duplicated, scoped JS IDs/schema/edges/state only; Python/PHP/browser NOT_RUN. next N10n2.

## 2026-12-04 — دليل استكمال مراجعة A00–A07
أضيف [دليل استكمال الفجوات والقبول](14-audit/A00-A07-CLOSURE-GUIDE.md) وربط بتقرير COVERAGE؛ ترتيب A00→A07، قيود الاختبارات المعزولة ومعايير الأدلة والحفظ المشروط. لا نتائج اختبار جديدة، ولا تعديل STATE أو التطبيق. تحقق بنيوي محدود للنص والروابط؛ Python validator الكامل لم ينفذ في هذه الجلسة.

## A08-N10n2 — VIEW graph reconciliation
2026-12-04 UTC | parent `3059df2455193e4a338e085adb7ce278f001da05` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 5 VIEW source rechecks; 12 new direct registered edges/1 already present; 1 recursive self-alias reconciled without self-edge. 433 VIEW; no-edge VIEW 82→81; unresolved VIEW 51→50; unresolved refs 53→52. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS integrity: 433 VIEW rows parsed, required fields/reference-list uniqueness, unique IDs/aliases/source paths, CURRENT SHA, no new self-edge and unchanged unrelated rows; new FILE/ROUTE IDs confirmed in earlier reads of 596 FILE and all 11 ROUTE shards at same parent. Full cross-registry validator NOT_RUN (no complete local checkout in this connector operation); existing global reference validity and all doc paths not asserted. PHP/DB/HTTP/browser NOT_RUN; no new visual combinations/PAGE/UI/issue IDs. Atomic documentation-only change; no application/DB/Railway/deployment changes; next A08-N10n3.


## 2026-12-04 — A00-R02
جرد جميع82تحذيرًا/110إحالات وتصنيفها مع حفظها؛ فحص1459رابط ملف دون أهداف مفقودة، والمدقق6437صفًا/0errors. توضيح wrapper Chromium المتعذر وPHP محلي متاح للاختبارات التالية؛ لا تعديل التطبيق أو نقطةA08، A00 PARTIAL.


## 2026-12-04 — A01-R04
سدجزءمقامالرموزباستخدامPHP8.2.32/tokenizer(305syntaxPASS،1660تصريحًا)،مطابقة236حزمةحزمةًبحزمةومحدداتmobile،مع20اختبارDDLلأدواتالتوثيق. لاسيرفرأوautoloadأومهاجراتأوDB؛A01PARTIAL،مؤشرA08محفوظ.


## 2026-12-04 — A02-R04
اختبارات10عقودPHPعلىالعامل/import/exportالأصلية(4PASS/6FAIL)،ومراجعة8FAIL_JSالسابقة؛توسعةQ03/M02/A03-S04/S05دونتكرارالمعرفات. لاحيأوDBأوqueueأوإصلاح؛A02PARTIALونقطةA08محفوظة.


## 2026-12-04 — A03-R02
نفذت19حالةPHPلعقودالتسعيروقواعدالحقول(12PASS/7FAIL)،وسعتA03-S02/T03وحددتحدوداختلافالتقريب.لاشراءأوDBأوحملة/cron؛catalogtestsمستقلةباقية؛A03PARTIAL.


## 2026-12-04 — A04-R02
تشغيل11حالةإنشاء/تفاصيل/دفع/إتماموretry(7PASS/4FAIL_UNITPHP)معحقنفشلnotify. وثقحدودالبدائلوالاختباراتغيرالمنفذةدونتغييرالتطبيق؛A04PARTIAL،مؤشرA08محفوظ.


## 2026-12-04 — A05-R02
نفذ6عقودPHPمحلية(5PASS/1FAILلمتطلبsyncمقترح)،ووثق6حالاتمزودغيرقابلةللتنفيذقبلوجودadapterوعقدربط. لاتكاملاتمصطنعةناجحةأوHTTPحيأوإصلاح؛A05PARTIALومؤشرA08محفوظ.


## 2026-12-04 — A06-R02
تشغيل23وحدةإيداع/ledger/refund/quoteوPayPalبموصلنقلوهمي(15PASS/8FAIL)،حفظحدودORMhooksوالتزامنوالـ44Gateway/7Payoutغيرالمنفذة.حديثسجلياختبارتمويل/سحبإلىPARTIAL؛لاأموال/DB/HTTPحيأوإصلاح،A06PARTIAL.


## 2026-12-04 — A07-R03
شُغلت19وحدةأمان(13PASS/6FAIL)وصُولحجرد39مشكلة مفتوحة،ورُبطت51هويةملفبالتدقيقSECالقائم مع إعادة قراءة السلسلة المؤثرة دون تشغيلها. أعيدت88نتيجةوحدة لتغير الأداة المشتركة وبقيت56PASS/32FAIL. توثيق فقط ومختبرذاكرة؛لااستقلالمثبتأوإغلاقA07أوتغييرمؤشرA08.

## A08-N10n3 — error layouts and API documentation dependencies
2026-12-04 UTC | parent `18f54587585d8fe1efb50ed372230b1b86a7d00b` | source-read snapshot `30012a1c6bc76ecc796ebf0086f56b39524ed341` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 12 VIEW records enriched (10 previously no-edge, 2 historical refs); 43 new edges, 2 historical report refs reclassified as documentary evidence; 433 VIEW, empty 81→71, unresolved VIEW 50→48, unresolved refs 52→50. [الدليل](06-components/IMPACT-MATRIX.md). Historical report preserved as evidence, not a runtime edge. Scoped JS integrity on 433 VIEW: JSONL/required fields/unique IDs/aliases/source paths/reference lists/current SHA/no self-edge/unchanged unrelated rows; FILE IDs confirmed from 596 FILE rows and ROUTE IDs from endpoint-01/all 11 endpoint shards at same parent. Full Python validator NOT_RUN (connector-only operation, no complete local checkout); global reference validity/doc-path existence not asserted. No PHP/DB/HTTP/browser/clipboard/remote CDN tests or new PAGE/UI/issue IDs. Atomic docs-only update; no application/DB/Railway/deploy changes; next A08-N10n4.
## 2026-12-04 — تسليم جولة استكمال A00–A07 الجزئية

أضيف إلى COVERAGE تقرير كل مرحلة:السابق،المضاف،الاختبارات،المعايير المحققة والمتبقية،والالتزامات الثمانية المحفوظة.88وحدةPHP جديدة=56PASS/32FAIL؛المقامات المصدرية منفصلة.كل المراحلPARTIAL،وبعض الباقي عمل لم ينفذ وليس مانع بيئة مثبتًا.حُفظت نقطةA08 الأحدث دون تغيير؛لا تطبيق/DB/Railway/نشر أو خدمات حية.


بوابة التسليم النهائية: validate_docs.py = 6446 سجلًا،0 أخطاء،79 تحذيرًا؛1501 هدف ملف محلي/0مفقود،ولا فحص anchors أو رابط خارجي. تطابق حقول استئناف A08 مع الأب المتصالح3e6ae36ec،وجميع التعديلات داخل docs؛لقطة الجودة قبل الحفظ في A00-A07-final-review-quality.json.

## A08-N10n4 — shared feedback/navigation dependency reconciliation
2026-12-04 UTC | parent `d963cf660ee68baf922d9b0b2bd5687b0fbbd457` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 12 VIEW enriched; 32 new source-backed dependency edges; 433 VIEW, no-edge 71→61, unresolved VIEW 48 (unchanged), unresolved refs 50 (unchanged). All affected records remain PARTIAL. [الدليل](06-components/IMPACT-MATRIX.md). Existing U117 extended, source-backed RTL rule and asset metadata documented. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths, unique reference lists, CURRENT SHA, no self-edges, unchanged unrelated rows; new FILE/ROUTE targets confirmed in 596 FILE rows and 11 endpoint shards at parent. Full Python cross-registry validator NOT_RUN (connector-only operation without complete local checkout); all global references/doc paths not asserted. PHP/DB/HTTP/browser/RTL/storage/network/performance tests NOT_RUN. No new PAGE/UI/issue ID. Atomic docs-only update; no application/DB/Railway/deploy changes; next A08-N10n5.

## A08-N10n5 — legacy authentication and collection graph reconciliation
2026-12-04 UTC | parent `5168819afcd6a458c88a8c5fa0b5315717f47597` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 9 VIEW enriched; 23 new source-backed edges; 433 VIEW; no-edge 61→59; unresolved VIEW 48→50 and unresolved refs 50→53 due to explicit recording of 3 previously unregistered legacy admin auth gaps. No previous gap removed or closed. [الدليل](06-components/IMPACT-MATRIX.md). U06/U92 expanded without new ID. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT source SHA, no self-edge, new VIEW targets and unchanged unrelated rows; new FILE/ROUTE/DB identities checked in four FILE, eleven endpoint and two table shards at parent. Full Python validator NOT_RUN (connector operation without local complete checkout); whole registry and document links not certified. PHP/DB/route:list/HTTP/browser/guard/OTP/email/RTL tests NOT_RUN. No new PAGE/UI/issue IDs. Atomic docs-only update; no application/DB/Railway/deploy changes; next A08-N10n6.

## A08-N10n6 — admin header and chart dependency reconciliation
2026-12-04 UTC | parent `ec8c4d3e7f6838cd5a1138c39bd51ed985e4840a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 7 VIEW enriched; 50 new source-backed dependency edges (header 14, announcement 3, charts 33); 433 VIEW, no-edge 59→58, unresolved VIEW 50 and refs 53 unchanged. All remain PARTIAL. [الدليل](06-components/IMPACT-MATRIX.md). Search provenance corrected without claiming runtime; existing issues retained. Scoped JS validation: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, unchanged unrelated rows; new FILE and ROUTE targets checked against 596 FILE and all 11 endpoint shards at parent. Full Python validator NOT_RUN (connector operation without complete local checkout); global reference/doc path validity not certified. PHP/DB/HTTP/browser/chart/role/Pusher/remote link/runtime tests NOT_RUN. No new PAGE/UI/issue ID. Docs only; next A08-N10n7.

## A08-N10n7 — admin language and user-management dependency reconciliation
2026-12-04 UTC | parent `ba65dc49ec4295ce42b2f22fca6d7ac720723a6a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 18 previously zero-edge VIEW enriched (5 language modals + 13 user-management components); 37 new registered edges; 433 VIEW, no-edge 58→40, unresolved VIEW 50→51, unresolved refs 53→54 because previously untracked payout modal reachability is explicit. All remain PARTIAL. [الدليل](06-components/IMPACT-MATRIX.md). Existing U06 payout gap retained; no identity, financial or translation operations performed. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; target IDs verified against 596 FILE and all 11 endpoint shards at same parent. Full Python validator NOT_RUN (connector-only operation without complete local checkout); global references/doc paths not certified. PHP/DB/HTTP/browser/translation provider/identity switch/delete/balance/payment/payout tests NOT_RUN. No new PAGE/UI/issue IDs. Atomic docs-only update; next A08-N10n8.

## A08-N10n8 — shared/root and dashboard dependency reconciliation
2026-12-04 UTC | parent `84866eed4df221f9ee592134c19f549ea656ebbc` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 14 VIEW records enriched, 12 previously zero-edge; 44 new registered edges; 433 VIEW, no-edge 40→28, unresolved VIEW 51 and refs 54 unchanged. One payout ref narrowed; empty table component stays zero-edge. All affected records remain PARTIAL. [الدليل](06-components/IMPACT-MATRIX.md). Conditional external integrations and payout reference recorded without live calls; zero-edge local markup retained. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; FILE/ROUTE targets checked in 596 FILE and 11 endpoint shards at parent, VIEW targets checked in full VIEW set. Full Python validator NOT_RUN (connector-only operation without complete local checkout); whole registry/doc path validity not certified. PHP/DB/HTTP/browser/SEO/clipboard/2FA/currency/external SDK tests NOT_RUN. No new PAGE/UI/issue IDs. Atomic docs-only update; next A08-N10n9.

## 2026-12-04 UTC — A00-R03:روابط الأقسام والصياغة

استكملت أول فجوة توثيقية من الجولة السابقة بفحص AST وslugger مثبتين:تصحيح6روابط وتنسيق اسم حقل حرفي،مع حفظ قبل/بعد و23اختبار أداة اصطناعي ناجح. توسعةA00-D01 والسجل نفسه دون تغيير التطبيق أو نتائج اختبارات الأعمال أو نقطةA08. النتيجة محدودة بنموذج Markdown؛A00PARTIAL.

بوابة الحفظ:6447سجلًا،0أخطاء،82تحذيرًا موروثًا؛المسح الساكن226وثيقة/9893رابطًا،صفر مرشحات أخطاء بعد التصحيح. حافظت الدفعة على A08-N10n8/next A08-N10n9 كما في parent المراجع.

## 2026-12-04 UTC — A01-R05:معنى أعمدة coupons

استكملتأول15عمودًاPENDINGمنقائمةA01إلىPARTIAL،معDDLوقراء/كتّابوربطالأثر،و23وحدةCouponمعزولةناجحة.وثقتفروقapply_moduleوطولsnapshotوحدودالتاريختحتD07/D09/U30القائمة؛لاDBأوseedأوإصلاحونقطةA08محفوظة.124PENDING→109فيالمقامالقائم،لاادعاءاكتمالالجردالدلالي.

بوابة A01-R05 قبل الحفظ:6449سجلًا/0errors/82warnings؛772عمودًا منها663PARTIALو109PENDING؛23وحدةCouponناجحة وصفرأخطاءMarkdownفيالفحصالمحدد.48علاقةحقل/مستهلك+2علاقتياختبارموثقة،لااكتمالgraph.

## A08-N10n9 — dashboard account and support dependency reconciliation
2026-12-04 UTC | parent `dd7659672e5329819693568fad36199689fac015` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 12 VIEW reviewed/enriched, 11 previously zero-edge; 60 new registered edges; 433 VIEW, no-edge 28→17, unresolved VIEW 51→53, refs 54→56 (two explicit Fancybox/stack gaps). Empty daybreak password partial remains zero-edge. All affected records PARTIAL. [الدليل](06-components/IMPACT-MATRIX.md). U81 expanded, no application or financial/identity/support operation performed. Scoped JS integrity: 433 VIEW JSONL parsed, required fields/unique IDs/aliases/source paths/reference lists/CURRENT SHA/no self-edge/unchanged unrelated rows; new FILE and ROUTE targets checked against 596 FILE and 11 endpoint shards at parent, VIEW targets against all 433 VIEW. Full Python validator NOT_RUN (connector-only operation without complete local checkout); global reference/doc path validity not certified. PHP/DB/HTTP/browser/RTL/KYC/password/ticket/attachment tests NOT_RUN. No new PAGE/UI/issue IDs. Atomic docs-only update; next A08-N10n10.

## 2026-12-04 UTC — A01-R06:تعريفات KYC والطلبات والقرار

استكمال17عمودًا مترابطًا(7kycs/10user_kycs)منPENDINGإلىPARTIAL،معDDLومعنىوقراء/كتّابوعلاقاتوحدودخصوصية.37وحدةمعزولة=27PASS/10FAIL،بتوسعةS13/S14دونمشاكلمكررة. وثقتفصلisKycMandatoryعنحالةالنوعوحدودالحذف/الاحتفاظ؛لاوثائقأوDBأوتطبيقأوإرسالأوحذفعلي،ومؤشرA08محفوظ.

بوابة A01-R06 بعد المصالحة مع `895ef6cbd8eaa64b49707a80a74df726a484a6ae`:6450 سجلًا/0errors/84warnings؛772 عمودًا منها680PARTIAL و92PENDING؛55 علاقة مصدر/حقل و4 علاقات اختبار جديدة. فحص226 وثيقة/9937 رابطًا بلا مرشحات خطأ محلية. حُفظت حقول استئناف A08-N10n9/next A08-N10n10 كما في الأب؛التحذيران الإضافيان واردان مع تحديث A08. [لقطة الجودة](17-indexes/machine/manual/A01-R06-quality.json).

## A08-N10n10 — dashboard payout and marketplace dependency reconciliation
2026-12-04 UTC | parent `7cb8931f8e1fb641bc463fc5d0ef723a550b0578` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 13 VIEW enriched, 112 new registered edges; 433 VIEW; no-edge 17→4, unresolved VIEW 53→60, refs 56→63. A08-U155 recorded; U55/U56/U59–U64 retained. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS validation: all 433 VIEW records parsed; required fields, unique IDs/aliases/source paths and reference lists, current target SHA for affected rows, no self-edge, 420 unrelated rows unchanged. FILE/ROUTE identities manually matched to prior reads of 4 FILE and 11 endpoint shards at the same parent; VIEW targets checked programmatically. Full Python validator NOT_RUN (no complete local checkout); global registry references/document links not certified. PHP/DB/HTTP/browser/RTL/financial/provider/chat/CDN tests NOT_RUN. No new PAGE/UI or test promotion. Next A08-N10n11; atomic docs-only update.

## A08-N10n11 — residual views and image dependency IDs
2026-12-05 UTC | parent `61a3fe94f1ad92bac954a191be4ea58cc25d6b12` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 433 VIEW; zero-edge 4→3; unresolved VIEW 60→56; unresolved refs 63→59; FILE 597→601; 8 VIEW enriched, 9 new asset edges, 4 new FILE IDs. Parent recount 597 (441+2+100+54), not 596 in prior batch narrative; historical record preserved. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS validation: 433 VIEW and 601 FILE records parsed; required fields, unique IDs/aliases/reference lists, CURRENT SHA, no self-edges, exactly 8 changed VIEW and 4 new FILE, new edge targets present. Full Python validator NOT_RUN (no complete checkout); other registry types/global links not certified. PHP/DB/HTTP/browser/RTL/runtime NOT_RUN. Docs-only; next A08-N10n12.

## 2026-12-05 UTC — A01-R07: سجل الترحيلات والأدوار والمشتركين

استكملت معنى وقراء/كتاب وأثر 14 عمودًا، منها 13 PENDING→PARTIAL (92→79 معلقة من 772)، مع 26 علاقة سجل جديدة و3 خطط اختبار قائمة. 11 مطابقة مصدرية ناجحة؛ لا PHP في البيئة الحالية ولا تشغيل DB/HTTP/browser. حُفظت إخفاقات الأمان السابقة وفروق observed، دون إصلاح أو قبول المراحل. صولح تحديث A08-N10n11 في الأب `ec14625810083ec21c715487b7e3e5d51047537f` وحفظ next A08-N10n12؛ المرجع الدلالي التالي payout_methods. الحفظ توثيقي فقط.

بوابة A01-R07: 6454 سجلًا، 0 errors و87 warnings لمراجع غير محسومة. فحص الروابط المحلية وأقسام Markdown بلا مرشحات خطأ؛ التحذيرات لا تساوي قبولًا. [لقطة الجودة](17-indexes/machine/manual/A01-R07-quality.json).

## A08-N10n12 — collection, admin modal and password contracts
2026-12-05 UTC | parent `7e2ef0bb2f013dbc5230c95619c20295add5ac7f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 VIEW evidence enriched; 4 new registered VIEW edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs (unchanged; no invented resolution). [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS verification: all 433 VIEW parsed; IDs/aliases/source paths/required fields/reference-list uniqueness, CURRENT SHA, no self-edge, changed rows only; new VIEW target IDs verified. Full Python validator NOT_RUN (no local complete checkout); global refs/doc paths not certified. PHP/DB/HTTP/route:list/browser/RTL/runtime NOT_RUN. No PAGE/UI/issue/test promotion. Next A08-N10n13.

## A08-N10n13 — direct consumer bounds and notification graph
2026-12-05 UTC | parent `41216904a9324962f84cef2c95f890bf243f532d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 6 VIEW enriched, 12 new registered dependency edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS verification: 433 VIEW JSONL parsed, required fields, unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, exactly 6 changed rows; 12 added edges target 3 ROUTE and 3 FILE identities verified in the 11 endpoint and 4 FILE shards at the same parent. Full Python validator NOT_RUN (connector operation without complete local checkout); global registry references/document links not certified. PHP/DB/HTTP/route:list/browser/RTL/Pusher tests NOT_RUN. Docs-only; next A08-N10n14.

## A08-N10n14 — special assets and notification event graph
2026-12-05 UTC | parent `a3b8368d13ada92e622ce67938abd2cf358a7a39` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 records enriched (9 VIEW/2 FILE), 22 new registered edges (14 VIEW/8 FILE); 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged; 601 FILE. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS validation: all 433 VIEW + 601 FILE JSONL records parsed; required fields, unique IDs/aliases/source identities, reference-list uniqueness, CURRENT SHA, no self-edge; every new dependency resolves in same-parent VIEW/FILE inventory, unrelated rows unchanged. Full Python validator NOT_RUN (connector-only, no complete checkout); other registry types, global links and runtime not certified. PHP/DB/HTTP/browser/RTL/broadcast/CDN NOT_RUN. No new PAGE/UI/issue/test promotion. Docs-only, next A08-N10n15.

## A08-N10n15 — marketplace chat producer/consumer reconciliation
2026-12-05 UTC | parent `a0f75cb61cfbb0d112b318b36a2b0e41f8eedb34` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 11 records enriched (3 VIEW/8 FILE); 22 new registered edges; 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs; 601 FILE. One explicit FILE unresolved reference added for update identifier/reachability. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS validation: all 433 VIEW and 601 FILE records parsed, required fields, unique IDs/aliases/source identities/reference lists, CURRENT SHA, no self-edges; all new dependency targets present; unrelated rows unchanged. Full Python validator NOT_RUN (no complete local checkout); global reference/document link validity not certified. PHP/DB/HTTP/browser/RTL/Pusher/Firebase NOT_RUN. Next A08-N10n16.

## A08-N10n16 — API documentation route and fragment reconciliation
2026-12-05 UTC | parent `0ba3e2730b723aceb62aeac00eb6e42216b69c6c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 14 VIEW enriched across 7 exact matching blob pairs; 50 new edges (30 documented endpoint references, 20 fragment navigation references); 433 VIEW, 3 zero-edge, 56 unresolved VIEW/59 refs unchanged. [الدليل](06-components/IMPACT-MATRIX.md). Scoped JS validation: 433 VIEW rows and endpoint-01 parsed, required fields/unique IDs/aliases/source paths/reference lists, CURRENT SHA, no self-edge, all new targets resolve in pinned inventory; 419 unrelated VIEW unchanged. Full Python validator NOT_RUN (no complete local checkout); global reference/document link validity not certified. PHP/DB/HTTP/browser/RTL/clipboard/token/payment NOT_RUN. Next A08-N10n17.

## A08-N10n17 — acceptance gap triage
2026-12-05 UTC | parent `182ba36baca88eb7a246024a1e32b92b5d09738d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / NOT_ACCEPTED. 433 VIEW (428 CURRENT/5 STALE; 431 PARTIAL dependency/2 UNKNOWN; 3 zero-edge), 56 VIEW/59 unresolved refs classified unchanged; 84 PAGE (all PARTIAL; 82 VISUAL_NOT_TESTED/2 BLOCKED_RENDER; 84 NOT_RUN); 176 distinct direct PAGE→VIEW targets, 257 VIEW without direct PAGE edge; 3545 UI-ELEMENT across 34 shards (3485 VISUAL_NOT_TESTED/60 BLOCKED_RENDER). [الدليل](14-audit/A08-ACCEPTANCE-RECONCILIATION.md). Scoped JS validation: 433 VIEW and 84 PAGE parsed together, required VIEW fields, unique VIEW IDs/aliases/paths/reference lists, CURRENT SHA, no self-edge, all PAGE→VIEW targets present, 377 unrelated VIEW unchanged; 34 UI shards read separately at same pinned parent, counts and within-shard ID uniqueness checked; cross-shard UI ID uniqueness and global refs not certified. Full Python validator NOT_RUN (no complete local checkout). No PHP/DB/HTTP/route:list/browser/RTL execution or test promotion. No closure; next A08-N10n18.

## A08-N10n18 — customer dashboard/payout PAGE/UI
2026-12-05 UTC | parent `bc065ca9d59fec7975559f3c570eb07ec388a211` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 91 UI-ELEMENT new; 4 VIEW enriched with 20 registered edges; PAGE 84→88, UI 3545→3636, VIEW 433. [الدليل](05-pages/customer-dashboard-payout-ui-map.md). Scoped JS validation: parsed 433 VIEW/84 existing PAGE, endpoint-03 and file-01; new IDs and references checked against these inventories; 4 changed VIEW, other 429 unchanged. Prior 34 UI shards scanned at pinned parent for matching target paths/IDs (no matches); no full cross-shard validator. Full Python validator NOT_RUN (no complete local checkout); no PHP/DB/HTTP/browser/RTL/provider/financial execution. New UI groups are semantic source census, not complete DOM/visual coverage. Next N10n19.


## A08-N10n19a — customer account PAGE/UI reconciliation
2026-12-05 UTC | parent `5532667eaa7b68fb74153ec7ccf2c27ee0794934` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 PAGE and 88 UI-ELEMENT new; 5 VIEW enriched with 29 new registered edges; PAGE 88→93, UI 3636→3724, VIEW 433. A08 PARTIAL. 
[الدليل](05-pages/admin-customer-ledger-map.md). Scoped JS validation: 88 existing PAGE + 100 VIEW in view-02 + endpoint-09 + file-01 parsed; new IDs and all new references checked, 88 new UI IDs unique within new shard; 35 existing UI shards scanned by target namespace before write; other 95 VIEW in shard unchanged; full cross-shard uniqueness, global doc links and Python validator NOT_RUN (no complete local checkout). Next A08-N10n19b.


## A08-N10n19b1 — admin customer transaction/payment histories
2026-12-05 UTC | parent `ad3c1650de056c97009f01cf80432941bd5ced6a` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE and 41 UI-ELEMENT new; 2 VIEW enriched with 9 registered edges; PAGE 93→95, UI 3724→3765, VIEW 433. A08 PARTIAL.
[الدليل](05-pages/admin-customer-ledger-map.md). Scoped JS validation: pinned parent 93 PAGE/100 VIEW in view-02/47 endpoint-09/file-01 and latest 88 UI records parsed; new IDs, new dependency targets, scope and state checked. Prior N10n19a scanned 35 older UI shards for entire admin/user_management namespace; those were not rescanned here. Global uniqueness/references/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/route:list/browser or financial execution. Next A08-N10n19b2.


## A08-N10n19b2 — admin customer order/KYC/activity/mail PAGE/UI
2026-12-05 UTC | parent `42d3742b7781b531cdbf2ffbf47ff874040800f9` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 7 PAGE and 116 UI-ELEMENT new; 7 VIEW enriched with 46 registered edges; PAGE 95→102, UI 3765→3881, VIEW 433. A08 PARTIAL.
[الدليل](05-pages/admin-customer-ledger-map.md). Scoped JS validation: pinned parent 95 PAGE/100 VIEW in view-02, endpoint-02/09/10/11, file-01, latest UI shards 36–37 parsed; new IDs, dependency targets, source ranges and write scope checked. Earlier 35 UI shards scanned for namespace in N10n19a and not rescanned here. Global uniqueness/references/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/route:list/browser/queue/mail or financial execution. Next A08-N10n20a.


## A08-N10n20a — admin marketplace PAGE/UI reconciliation
2026-12-05 UTC | parent `df263c41364af14cfe9c471a70589775918404a0` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 7 PAGE and 150 UI-ELEMENT new; 7 VIEW enriched with 44 registered edges; PAGE 102→109, UI 3881→4031, VIEW 433. A08 PARTIAL.
[الدليل](05-pages/admin-module-marketplace-map.md). Scoped JS validation: 102 PAGE/100 VIEW in view-02/endpoint-11/file-01 parsed; all 38 existing UI shards (3881 rows) checked at pinned parent for market namespace and new PAGE prefix, zero matching rows; uniqueness checked within two groups 01–19 and 20–38, not cross-group globally. New IDs, references, range bounds, state and docs-only write scope checked. Full Python validator/global links/runtime NOT_RUN (no complete checkout). Next A08-N10n20b.


## A08-N10n20b — admin card/topup order PAGE/UI reconciliation
2026-12-05 UTC | parent `0284638f02ac126bc1840c0e20725921a634e691` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 130 UI-ELEMENT new; 4 VIEW enriched with 49 registered edges; PAGE 109→113, UI 4031→4161, VIEW 433. A08 PARTIAL.
[الدليل](05-pages/admin-module-orders-map.md). Scoped JS validation: 109 PAGE, view-01/02, endpoint-02/09/10, file-01 parsed; all 39 prior UI shards (4031 rows) checked for target namespace and PAGE prefix, zero matches. New IDs, dependency targets, source range bounds, state and docs-only write scope checked. Global uniqueness/doc links and Python validator NOT_RUN (no complete checkout). No PHP/DB/HTTP/browser/financial delivery or notification execution. Next A08-N10n21a.


## A08-N10n21a — global financial PAGE/UI
2026-12-07 UTC | parent `eba401da71af3da947d6af92d391a65f9329189e` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 4 PAGE and 135 UI-ELEMENT new; 4 VIEW enriched with 60 registered edges; PAGE 113→117, UI 4161→4296, VIEW 433. A08 PARTIAL.
Scoped JS: 113 PAGE, view-01/02, endpoint-02/09/10, file-01/03/04 parsed; 40 existing UI shards (4161 rows) checked for source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (local checkout unavailable; DNS failed). All 4 Blade blobs match observed deployment; controller/route observed drift not rechecked. PHP/DB/HTTP/route:list/browser/financial execution NOT_RUN. Next A08-N10n21b.
[الدليل](05-pages/admin-customer-ledger-map.md).


## A08-N10n21b — financial method settings PAGE/UI
2026-12-08 UTC | parent `c7285bcb17b3ebccf925e0586129eb9e02d2b66d` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 9 PAGE and 282 UI-ELEMENT new; 9 VIEW enriched with 72 registered edges; PAGE 117→126, UI 4296→4578, VIEW 433. A08 PARTIAL.
Scoped JS: 117 PAGE, view-01/02, endpoint-08/10, file-01/03/04 parsed; 41 existing UI shards (4296 rows) checked for source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. All 9 Blade blobs match observed deployment; controller/route observed drift not rechecked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/financial execution NOT_RUN. Asset references not found in scoped registry shards (not a missing-file claim): [["payment_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file.svg"],["payment_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file-light.svg"],["payout_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file.svg"],["payout_methods/manual/create","FILE:project/project/assets/admin/img/oc-browse-file-light.svg"],["payout_methods/withdraw_days","FILE:project/project/assets/admin/img/day-off1.png"]] Next A08-N10n22a.
[الدفع](05-pages/admin-support-website-map.md) و[السحب](05-pages/admin-kyc-payout-map.md).


## A08-N10n22a — admin KYC PAGE/UI
2026-12-08 UTC | parent `95873fdf19566b5a0b93abcfa5210f009f8d070c` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 PAGE and 152 UI-ELEMENT new; 5 VIEW enriched with 45 registered edges; PAGE 126→131, UI 4578→4730, VIEW 433. A08 PARTIAL.
Scoped JS: 126 PAGE, view-01, endpoint-09/10, file-01/03/04 parsed; 42 existing UI shards (4578 rows) checked for KYC source paths/new PAGE prefix, zero matches. New IDs, dependency targets and source range bounds checked. All 5 Blade blobs match observed deployment; controller/route observed drift not rechecked. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/notification NOT_RUN. All listed asset IDs resolved. Next A08-N10n22b.
[الدليل](05-pages/admin-kyc-payout-map.md).


## A08-N10n22b — admin support and notification reconciliation
2026-12-08 UTC | parent `6fd55444ef31842a3d7c6f052fdb4120f008141f` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 2 PAGE and 82 UI-ELEMENT new; 2 VIEW enriched with 25 registered edges; 1 existing header VIEW and 8 existing UI-ELEMENT enriched (10 UI edges), no new notification PAGE. PAGE 131→133, UI 4730→4812, VIEW 433. A08 PARTIAL.
Scoped JS: 131 PAGE, view-01/02, endpoint-08/09, file-01/03/04, ui-element-12 parsed; 43 existing UI shards (4730 rows) checked for support paths/new PAGE prefix (zero) and header (41 existing, reused). New IDs, dependency targets and source range bounds checked. 3 Blade + 2 controllers + admin.php + custom-filepond.js + 2 events (9 blobs) match observed deployment. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/notification/broadcast NOT_RUN. All listed asset IDs resolved. Next A08-N10n23a.
[الدليل](05-pages/admin-support-website-map.md).


## A08-N10n23a — CMS page gap reconciliation (existing inventory)
2026-12-08 UTC | parent `97b2cf7f897239dc646bd5d733957aaa35170892` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY / VISUAL_NOT_TESTED. 5 existing PAGE and 5 existing VIEW reconciled, 15 of 90 existing UI-ELEMENT enriched; 42 PAGE + 53 VIEW + 28 UI registered edges added; no new PAGE/UI/VIEW. PAGE 133, UI 4812, VIEW 433 unchanged. A08 PARTIAL.
Scoped JS: 133 PAGE, view-01, endpoint-03/08, file-01/03/04 and ui-element-29 parsed; 44 existing UI shards (4812 rows) scanned for five paths and CMS page prefixes; exactly 90 matches in shard29, zero elsewhere. Stable IDs retained; added references checked against registry and existing UI counts. 5 Blade + 2 controllers + admin.php + 2 models + Frontend/Translatable traits + hs-file.min.js (13 blobs) match observed deployment. Full Python validator/global links/cross-shard uniqueness NOT_RUN (no complete local checkout). PHP/DB/HTTP/route:list/browser/storage/public render/indexing NOT_RUN. Listed new asset references resolved. Next A08-N10n23b.
[الدليل](05-pages/admin-support-website-map.md).

## A08-N10n23b — CMS menu/content reconciliation
2026-12-08 UTC | parent `4122645ba584e1644a949b630651cddca4f9a4fb` | target `b405dd9107583929ea280e091a945f0ced4ccba8` | observed `55e286591ac09b60129153c364212d4d5f1067aa` | PARTIAL / STATIC_ONLY. 4 PAGE + 5 VIEW + 17 existing UI-ELEMENT enriched; 39 PAGE + 52 VIEW + 58 UI edges added. No new PAGE/UI/VIEW IDs. U158/U159 and expansions W04/U02. Scoped JS parsed 890 records in 6 shards; unique IDs within scope, added dependencies resolved, no self-edges, row counts unchanged, cursor checked. Full Python validator/global registry links NOT_RUN (no local checkout). Target→observed compare 11 commits/12 changed paths; none of 22 selected controller/model/helper/provider/config/route/Blade paths in diff. Diff-based parity, not independent blob comparisons. Public nav/footer documented as readers; their registry rows not changed in this scoped batch. No application/DB/Railway changes, no runtime/visual tests. [الدليل](05-pages/admin-support-website-map.md). Next A08-N10n24a. Revert docs commit only.

- 2026-12-09 — A08-N10n24a1: reconcile existing public Dark/Light nav/footer registry edges (4 VIEW, 24 indirect edges); 9 source/observed blob pairs equal; scoped validation only; A08 PARTIAL. Next A08-N10n24a2. No app change.

- 2026-12-09 — A08-N10n24a2: reconcile existing control panel PAGE/VIEW/UI/settings edges; {"page-01":3,"view-01":3,"ui-element-28":10,"ui-element-31":11,"setting-01":10} changed rows; {"page-01":23,"view-01":26,"ui-element-28":20,"ui-element-31":17,"setting-01":20} new edges; 1017 scoped rows parsed; no new identities. 11 target/observed blob pairs equal (3 Blade, controller, admin routes, model, Kernel, schedulelist, generalsettings, API HomeController and API routes). Full Python/global registry validation NOT_RUN; PHP/DB/HTTP/browser/scheduler NOT_RUN. A08 PARTIAL. adopt bounded functional delivery path A08-EXIT→A09–A14; no acceptance criteria waived, no app change.

- 2026-12-09 — A08-EXIT-01: bounded exit inventory, 50 PAGE/VIEW/UI shards read; A08-EXIT-01: PAGE 133 / VIEW 433 / UI 4812 (50 shards; 5378 total rows, not a coverage percentage). 237 distinct direct PAGE→VIEW targets, all resolved; 196 VIEW without direct PAGE edge (103 admin / 49 dark / 32 light / 12 other); not proof of missing pages. All rows PARTIAL. 1 PAGE + 5 VIEW + 32 UI STALE retained; 6 PAGE/7 unresolved refs + 56 VIEW/59 refs; UI 0 explicit unresolved refs. 131 PAGE VISUAL_NOT_TESTED / 2 BLOCKED_RENDER; 4752 UI VISUAL_NOT_TESTED / 60 BLOCKED_RENDER. 133 PAGE runtime NOT_RUN; UI 1928 explicit NOT_RUN, 2884 absent runtime_result (not PASS). Full validator and cross-group uniqueness NOT_RUN; scoped batch uniqueness only. 3 module route blobs match observed. Next A08-EXIT-CATALOG. No application change.

- 2026-12-09 — A08-EXIT-CATALOG: 13 new PAGE, 329 new UI-ELEMENT, 26 existing VIEW classified/enriched; 161 new VIEW edges; PAGE 133→146, VIEW 433 unchanged, UI 4812→5141. All PARTIAL. 44 prior UI shards/4812 rows checked for scoped paths and new PAGE prefix (zero); 1195 scoped PAGE/VIEW/FILE/ROUTE/DB rows parsed; new IDs/dependencies/range bounds checked. Target→observed compare ahead 11 commits/12 changed paths, none among 26 Blade/7 controllers/admin-module.php. Diff-based parity only. Full Python/global validation/runtime/browser NOT_RUN. Existing VIEW edges outside scope retained: 0. Next A08-EXIT-CUSTOMER-SHARED. No application change.

- 2026-12-09 — A08-EXIT-CUSTOMER-SHARED: 2 new logical PAGE (4 index VIEW + 2 modal VIEW); 152 new UI-ELEMENT; 19 existing VIEW evidence/edges reconciled (68 new edges), 10 existing PAGE enriched (33 edges); PAGE 146→148, VIEW 433, UI 5141→5293. 1308 scoped rows parsed; 45 old UI shards/5141 rows checked for scoped paths, only 3 existing user_add_success controls outside the 12 candidate components; no target duplication. 21 initial customer/admin/auth candidates: six orders views (4 index+2 modal), one empty password partial, 12 admin components, two legacy auth views unresolved. Current direct PAGE→VIEW targets 286; 147 VIEW lack direct PAGE reference, 63 have registered incoming VIEW edge, 84 no registered incoming VIEW edge (not missing/unused proof). Full Python validator/global cross-shard checks and runtime NOT_RUN; A08 PARTIAL; transition A09. Handoff A09-N01; no app changes.

### A09-N01a — مصالحة إعدادات الثيم واللغة
- 2026-12-09 UTC؛ ChatGPT؛ docs/change-history؛ parent 7edee8bc34f438dc79149189f353b68759d9aa80؛ target b405dd9107583929ea280e091a945f0ced4ccba8، observed 55e286591ac09b60129153c364212d4d5f1067aa (رأس Git ثابت، لا إثبات deploy حي).
- تحديث docs/09-settings/{SETTINGS-REGISTRY,control-panel-writers,notification-language-plugin-writers}.md؛ setting-01.jsonl 45→51 صفًا (6 إضافة و1 توسعة)، ANALYSIS-STATE.json next_action=A09-N01b. ربط A03-W04/A08-U24/A05-M42 دون تكرار معرف مشكلة. لا تغيير التطبيق/DB/Railway أو نشر.
- تحقق JS محدود: JSONL parse، uniqueness داخل جزء SETTING، الحقول المطلوبة، SHA/status/dep state، المراجع الجديدة DB/COLUMN/FILE مثبتة من الأجزاء المقروءة، حالة الاستئناف والمستندات المعدلة. لا checkout محلي ولا تشغيل validate_docs.py الكامل؛ لا PHP/DB/HTTP/browser. PARTIAL. التراجع بعكس commit التوثيق بعد مراجعة أثر الاستئناف، دون force.

### A09-N01b1 — الهوية وCMS وSEO والقوائم
- 2026-12-09 UTC؛ ChatGPT؛ parent 458b28b6585bbf6c3c19903d88adec90927f27d0؛ docs/change-history؛ target b405dd9107583929ea280e091a945f0ced4ccba8؛ observed unchanged، لا نشر.
- تحديث ثلاثة مراجع settings، setting-01.jsonl 51→70 (19 إضافة و2 توسعة)، ANALYSIS-STATE.json next_action=A09-N01b2، هذا السجل. لا تعديل تطبيق أو DB أو Railway.
- تحقق محدود JS: JSONL/IDs داخل الجزء/required fields/status/SHA/state؛ DB وFILE للمراجع الجديدة موجودة في الأجزاء المقروءة؛ لا validator Python الكامل ولا اختبار تشغيل أو بصر أو تخزين. لا claim global completeness. التراجع بعكس commit التوثيق بعد مراجعة الاستئناف.

### A09-N01b2 — حصر حقول المحتوى الديناميكية
- 2026-12-09 UTC؛ ChatGPT؛ parent bdf92a2d332aa810331154fcfb68880d857e9bbc؛ target b405dd9107583929ea280e091a945f0ced4ccba8؛ docs/change-history فقط.
- setting-02.jsonl جديد (141 SETTING PARTIAL؛ setting-01 70 محفوظ دون تعديل)، عقد المحتوى وسجل الإعدادات وKNOWN-ISSUES (A09-S01)، الحالة next_action=A09-N01c وهذا السجل. لا تعديل التطبيق/DB/Railway أو نشر.
- تحقق JS محدود: extraction 26/33/141، 34 shared، 2 missing/1 orphan؛ uniqueness عبر جزأي SETTING والحقول/sha/state؛ DB/COLUMN/FILE من الأجزاء المقروءة. لا validator Python الكامل، لا PHP/DB/HTTP/browser. لا قبول كامل أو اختبار فعلي. التراجع بعكس commit بعد مراجعة الاستئناف.

### A09-N01c-N02 — قاموس الترجمة والعملات وإعدادات القنوات والصيانة والإضافات
- 2026-12-09 UTC؛ ChatGPT؛ docs/change-history؛ parent ba4e22fbee5cb08ca929fdc417202b8f530d03fa؛ target b405dd9107583929ea280e091a945f0ced4ccba8؛ observed Git head ثابت. تحديث ثلاثة مراجع settings وإضافة عقد العملة وsetting-03 (98 خيارًا جديدًا؛ 309 تراكميًا)، KNOWN-ISSUES A09-S02، حالة A09-EXIT، CHANGELOG. لا تعديل التطبيق/DB/Railway أو نشر.
- تحقق JS محدود من JSONL/IDs عبر ثلاثة أجزاء والحقول وSHA والحالة، بعض FILE edges مؤجلة عمدًا للتحقق، لا validator Python الكامل (لا checkout) أو تشغيل PHP/DB/HTTP/browser/SMTP/Azure/FX. PARTIAL؛ التراجع بعكس commit التوثيق بعد مراجعة الاستئناف.

### A09-EXIT — تسليم المرحلة الجزئي
- 2026-12-09 UTC؛ ChatGPT؛ parent 44fa39c1d69be6a0ebca94407b82d4891c99437d؛ docs/change-history؛ target b405dd9107583929ea280e091a945f0ced4ccba8. 15 new SETTING، 28 FILE edges restored، manual SMS DB links؛ تحديث سجل الإعدادات وعقد القوالب وA09-HANDOFF والحالة next_action=A10-N01. A09 PARTIAL لا قبول نهائي.
- تحقق scoped JS: IDs across three setting parts, field schema, state, added FILE/DB targets checked from prior file/table records; no full validator or PHP/DB/HTTP/browser. لا تعديل التطبيق أو DB أو Railway أو نشر. التراجع بعكس commit بعد مراجعة الاستئناف.

### A10-N01 — قواعد السعر والحملات والقسائم
- 2026-12-09 UTC؛ ChatGPT؛ parent adc07a7b1477c90935ad6fdc06649e278ca39556؛ target b405dd9107583929ea280e091a945f0ced4ccba8؛ docs/change-history فقط. عقد marketing-price-lifecycle، A10-M01/M02، TEST-MATRIX/4 existing TEST evidence، setting-04 (25 new، 349 total)، سجل الإعدادات والحالة next_action=A10-N02 وهذا السجل. لا تعديل تطبيق أو DB أو Railway أو نشر.
- تحقق JS محدود: uniqueness across 4 SETTING parts، required keys، source SHA/state، 4 existing TEST IDs retained، DB/FILE targets مثبتة سابقًا. حساب اصطناعي توضيحي وليس تشغيل PHP. لا full Python validator ولا اختبار functional/visual. PARTIAL؛ التراجع بعكس commit بعد مراجعة الاستئناف.

### A10-N02 — تسليم التسويق واستئناف الدعم

- 2026-12-09 UTC، ChatGPT، parent fcc843d030d28c5d9cb02c3fa83ae2b86b7be532، target b405dd9107583929ea280e091a945f0ced4ccba8. A10-HANDOFF، مراجعة schema الإحالات وAll Marketing والاشتراك والتقييمات، A10-M03، TEST واحد جديد و3 حالات قائمة مرتبطة بالأدلة، A10 PARTIAL، next_action=A11-N01. قابل للتراجع بعكس commit التوثيق.
- فاحص Python لكامل التوثيق: 8571 سجلًا و0 أخطاء و91 تحذيرًا قائمة. اختبارات التطبيق والعرض NOT_RUN.

### A11-N01 — دورة التذاكر

- 2026-12-09 UTC، ChatGPT، parent d7c366db8f322403ad66c7be06efcb8d468330c8، target b405dd9107583929ea280e091a945f0ced4ccba8. وثّقت انتقالات Web/API/Admin والمرفقات والإشعارات، أضفت A11-T01..T03 وربطت أربعة اختبارات قائمة، وحدّثت الاستئناف إلى A11-N02. A11 PARTIAL.
- فاحص Python لكامل السجل: 8571 سجلًا، 0 أخطاء و91 تحذيرًا قائمة. اختبارات التشغيل والعرض NOT_RUN.

### A11-N02 — تسليم الدعم والإشعارات

- 2026-12-09 UTC، ChatGPT، parent 782e873446bf836b388c713c76806ed116a90f57، target b405dd9107583929ea280e091a945f0ced4ccba8. A11-HANDOFF يقيد القوالب والقنوات والمستلمين والفشل، وA11-T04..T06 موثقة، أربعة اختبارات قائمة ربطت بالأدلة. A11 PARTIAL، next_action=A12-N01.
- فاحص Python: 8571 سجلًا، 0 أخطاء و91 تحذيرًا قائمًا. اختبارات التشغيل والعرض NOT_RUN.

### A12-N01 — مقام المخطط ومصالحة الدعم والإشعارات

- 2026-12-09 UTC، ChatGPT، parent d5c4bcb24f3e6329346a0821e7a8c993f46dfd65، target b405dd9107583929ea280e091a945f0ced4ccba8. طابقت 59 جدولًا و764 عمودًا من dump مع السجل، وراجعت 7 جداول و57 عمودًا و5 معالجات API وربطت الحواف بالأدلة القائمة. A12 PARTIAL؛ سجل الاستكمال A12-N02 للسوق.
- فاحص Python: 8571 سجلًا و0 أخطاء و91 تحذيرًا قائمة. DB/HTTP/client NOT_RUN.

### A12-N02 — جداول السوق وعقود العرض والمحادثة

- 2026-12-09 UTC، ChatGPT، parent ab39edfec88f8afe5e0489037e14ec967903f34e، target b405dd9107583929ea280e091a945f0ced4ccba8. تحققت من 7 DB و86 COLUMN، وربطت 7 معالجات قائمة وعقد processing في A12-M01. سجل الاستكمال A12-N03 للطلبات والدفتر. A12 PARTIAL.
- فاحص Python: 8571 سجلًا، 0 أخطاء و91 تحذيرًا قائمًا. فحوص DB/HTTP/عميل/دفع NOT_RUN.

### A12-N03 — مخطط الطلبات والدفتر المالي

- 2026-12-09 UTC، ChatGPT، parent 3266d9fb48344a4dfc573f230215641ca71379d8، target b405dd9107583929ea280e091a945f0ced4ccba8. 5 DB و83 COLUMN موجودة، 13 معالج API ربطت بأدلة القراءة والكتابة، وA12-M02 لمصدر طلب TopUp. سجل الاستكمال A12-N04 لعقود التنفيذ المالي. A12 PARTIAL.
- فاحص Python: 8571 سجلًا و0 أخطاء و91 تحذيرًا قائمًا. DB/HTTP/client/payment NOT_RUN.

### A12-N04 — عقود تنفيذ الدفع والسحب وسجل السوق

- 2026-12-09 UTC، ChatGPT، parent f7469fb8c77d0d7546ef849903ac1f0d0b9dca94، target b405dd9107583929ea280e091a945f0ced4ccba8. ربطت أدلة 12 معالجًا قائمًا وأضفت A12-M03/M04، وأبقيت walletPayment غير محسوم. الاستكمال A12-N05 للكتالوج. A12 PARTIAL.
- فاحص Python: 8571 سجلًا و0 أخطاء و91 تحذيرًا قائمًا. DB/HTTP/client/payment/providers NOT_RUN.

### A12-N05 — الكتالوج والمخزون وعقود API

- 2026-12-09 UTC، ChatGPT، parent 614af0ca6148c4ee4c3f886ef4a250248dd7783b، target b405dd9107583929ea280e091a945f0ced4ccba8. طابقت 9 DB و133 COLUMN وربطت 18 معالجًا، وأضافت الدفعة A12-M05/M06. الاستكمال A12-N06 للهوية. A12 PARTIAL.
- فاحص Python: 8571 سجلًا و0 أخطاء و91 تحذيرًا قائمًا. DB/HTTP/client/queue/providers NOT_RUN.

### A12-N06..N08 — تسليم البيانات وواجهة التطبيق

- 2026-12-09 UTC، ChatGPT، parent 4da0b433692a8ee1ccbce12b23f6e69455a2bf7f، target b405dd9107583929ea280e091a945f0ced4ccba8. مصالحة 32 معالجًا لعقود الهوية والسوق؛ أصبح مقام API 93 عقدًا مصدرّيًا و2 غير محسومة من 95. مراجعة 79 عمودًا في خمسة جداول وإضافة A12-M07/M08. A12-HANDOFF مع بقاء A12 PARTIAL وnext_action=A13-N01.
- فاحص Python لكامل التوثيق، وتحقق الهوية والأدلة والروابط. اختبارات DB/HTTP/client/providers وعقود النشر NOT_RUN.

### A13-N01 — بناء صورة النشر والإقلاع

- 2026-12-09 UTC، ChatGPT، parent 15d6a6f2c741aa9482f3b4ccb44dd162082c05fe، target b405dd9107583929ea280e091a945f0ced4ccba8. مصالحة ست هويات FILE، منها ثلاث جديدة. A13-R01/R02 وحدود التخزين والنسخ والفحص موثقة. الاستكمال A13-N02.
- 6 PASS_SYNTAX عبر sh -n. فاحص Python: 8574 سجلًا و0 أخطاء و91 تحذيرًا قائمًا. image build وDB/Apache/HTTP/restore/Railway NOT_RUN.

### A13-N02 — الجدولة والعمال وتخزين حالة التشغيل

- 2026-12-09 UTC، ChatGPT، parent 1fffad20f086b35caadde3b2cf65ce2232666444، target b405dd9107583929ea280e091a945f0ced4ccba8. ربط ست هويات FILE بالجدولة والطابور والتخزين، وأضاف A13-R03 لمتطلبات DDL المشروطة، وصالح S01–S06/Q01–Q06. التالي A13-N03.
- SOURCE_CHECK لخمسة أوامر وستة تعريفات وست مهام وخمسة أسماء جداول تشغيل. فاحص Python: 8574 سجلًا و0 أخطاء و91 تحذيرًا قائمًا. PHP/DB/HTTP/queue/schedule/Storage/Railway NOT_RUN.

### A13-N03 — تسليم التشغيل والاستقلالية

- 2026-12-09 UTC، ChatGPT، parent cac79a3e53bf002970b5df5bd5d63a7a63e07a5e، target b405dd9107583929ea280e091a945f0ced4ccba8. مصالحة تدقيق الاستقلال عند 119e646، تطابق 51 blob و9 ملفات تشغيل، و236 قيد Composer؛ ربط أربعة FILE بالأدلة وتسليم A13. التالي A14-N01.
- فاحص Python: 8574 سجلًا، 0 أخطاء و91 تحذيرًا قائمًا. التشغيل والاتصالات وملكية الحسابات لم تتحقق.

### A14-N01 — تقرير تسليم التحليل وحدود القبول

- 2026-12-09 UTC، ChatGPT، parent 7ac0ec2eaf56bb76aede3ac17bcc7de7d728108c. تقرير FINAL-ACCEPTANCE للمراحل A00–A13، وتصحيح 7 هويات دليل تاريخية، وربط الفهرس والتغطية. A14 جزئية؛ الاستكمال A14-N02 للاختبار المعزول عند توفره.
- فاحص Python: 8574 سجلًا و0 أخطاء و91 تحذيرًا. فحوص أدوات 20 parser و23 Markdown و6 shell PASS؛ JS 7PASS/4FAIL لكل مرجع، وPHP التاريخية محفوظة دون إعادة. DB/HTTP/browser/Docker/providers NOT_RUN.

### A14-N02 — إعادة الوحدات المعزولة وحفظ موانع القبول

- 2026-12-09 UTC، ChatGPT، parent 1e6f760ea1995d3647adc4f075df42b64d0fbf93. أعيدت 148 وحدة PHP (106 PASS،42 FAIL) ووحدات المخزون JS على مرجعي المصدر، وتطابقت الحالات مع الأدلة المحفوظة. صولحت صياغة 305+3 ملفات. سجل قياس A14-N02 وربط أربع خطط قائمة.
- A14 يبقى PARTIAL؛ الاستكمال المشروط A14-RUNTIME-ACCEPTANCE. اختبارات Laravel/DB/HTTP/browser/queue/restore/providers وقارئ مستقل لم تنفذ.

### A14-L10N-01 — مقارنة مسارات التعريب بالأصل

- 2026-12-10 UTC، ChatGPT، parent 12429376f1d23e07bf921d11393061562fdc3e32. مقارنة الأصل 953056b بمصدر النشر المرصود 55e2865، حفظ الأولوية بين JSON وDB ومسار اختيار اللغة، توثيق A09-S03، وتصحيح ملخص معيار تحديث قوالب A08-U10. الاستكمال A14-RUNTIME-ACCEPTANCE مع دراسة التعريب ضمن القراءة.
- فحص مستقل لطرفي القاموس العربي والإنجليزي: 2356 مفتاحًا لكل طرف، تطابق المفاتيح والمتغيرات ودون مفاتيح مكررة. فاحص التوثيق: 8574 سجلًا، 0 أخطاء، 91 تحذيرًا قائمًا. PHP/Laravel/DB/HTTP/browser/Azure NOT_RUN. توثيق فقط دون تغيير التطبيق أو النشر.

### A14-L10N-02 — مطابقة أرشيف الإصدار وأصل التعريب مع النشر

- 2026-12-10 UTC، ChatGPT، parent 2461a86f2ec43f4f9e25307e83d8f16e81d2a406. إعادة تنزيل أرشيف الإصدار والتحقق من SHA-256 ومطابقة 54,227 ملفًا مع main، ثم جرد 486 مسارًا تاريخيًا و39 التزامًا إلى مصدر النشر، منها 439 مسارًا بفرق صافٍ. رُبطت دفعات التعريب ومقامات القواميس بالفرق ووُثقت حدود التغطية السابقة. [المقارنة](14-audit/ORIGINAL-TO-PUBLICATION.md). بقي مسار الاستكمال A14-RUNTIME-ACCEPTANCE.
- فحوص Git وZIP وCSV نجحت. فاحص التوثيق: 8574 سجلًا، 0 أخطاء، 91 تحذيرًا قائمًا. التطبيق وقاعدة البيانات وAzure والمتصفح لم تُشغَّل.

### A14-L10N-03 — خطة صيانة التعريب وجعل العربية لغة المصدر

- 2026-12-10 UTC، ChatGPT، parent d8c192f0c67c907c46ed37106755cb088fec73f0. وضع [خطة العربية أولًا](09-settings/ARABIC-FIRST-LOCALIZATION-PLAN.md) على مرجع الأصل 953056b ومصدر النشر 55e2865. الخطة تقترح واجهات مشتركة وقاموسًا عربيًا مرجعيًا وحزمة إنجليزية في DB ومراحل ترحيل وقبول. لا تغييرات تطبيق أو DB أو نشر. يبقى A14-RUNTIME-ACCEPTANCE مسار استكمال التحليل.

### A14-L10N-04 — بدء جرد تصميم الصفحات ومحرر المحتوى

- 2026-12-10 UTC، ChatGPT، parent cd4c1e906ceb92b824be5007078b8fb6a9d396cf، source 55e286591ac09b60129153c364212d4d5f1067aa. بدأ جرد [ترابط العرض والتحرير للقالبين](05-pages/storefront-cms-ui-map.md). طابق 27 قالب قسم و22 مجموعة إعداد منسوبة لقوالبها. وثقت العقود الحالية لهيكل الصفحة والحقول المشتركة والمترجمة وSEO والبطاقات والتنبيهات، مع بوابات قبول بصرية ووظيفية معلقة. الاستكمال L10N-02 للترويسة والبحث والكتالوج. لا تغيير للتطبيق أو البيانات أو حالة النشر.

### A14-L10N-05 — متابعة الترويسة والبحث والكتالوج

- 2026-12-10 UTC، ChatGPT، parent 5c4c852d4b43dbe442d772295e56883df01247a9. ثُبّت مصدر النشر 55e2865. تتبع مصادر أسماء الفئات والمنتجات والخدمات وروابطها من الإدارة إلى القوائم والبحث والتفاصيل. سجلت L10N-CAT-01 وL10N-CAT-02، وأضافت أداة Node لإعادة نتائج مستمعات البحث الثلاثة. الاستكمال L10N-03. [الأدلة](05-pages/storefront-catalog-ui-map.md).
- تكررت في أداة Node حالات الرد الفارغ والرد المتأخر ورمز نوع النتيجة في القالبين وDaybreak. تحقق التوثيق 8574 سجلًا، 0 أخطاء و91 تحذيرًا قائمًا. لا اختبار تطبيق أو قاعدة حية أو عرض مرئي، ولا تعديل للتطبيق أو البيانات أو النشر.

### A14-L10N-06 — متابعة السلة والشراء والمحفظة

- 2026-12-10 UTC، ChatGPT، parent `ce725633a6585fbea4988420aaf6be101d749778`، source `55e286591ac09b60129153c364212d4d5f1067aa`. وثّق مسار الأسماء والرسائل من السلة إلى الدفع والطلب والقيد والإشعار، وسجل L10N-CHK-01–03. أعادت أداة Node خلط لغة الدفع ورسائل انتظار الأكواد في 16 حالة ضمن ثمانية قوالب، وسجلت بوابة قبول معزولة معلقة. حُفظ L10N-04 للاستئناف، وبقيت بوابة A14 التشغيلية في الحالة. نطاق الالتزام التوثيق وأداة أدلته. [الدفعة](05-pages/storefront-cart-checkout-ui-map.md#a14-l10n-06--لغة-السلة-والشراء-والمحفظة).

### A14-L10N-07 — إدارة المحتوى المترجم واعتماد الإنجليزية

- 2026-12-10 UTC، ChatGPT، parent `5f5f2dfa50891d05337a03d42927619f07fcbeaa`، source `55e286591ac09b60129153c364212d4d5f1067aa`. دُققت مسارات تحرير الكتالوج والصفحات والأقسام والقوائم وقوالب الإشعار والقاموس، وتتبعت بوابة الاختيار الحالية. طابق فحص Python 12 عقدًا مصدريًا. سُجلت L10N-ADM-01/02 وامتداد دليل A08-U10 واختبار القبول المعلق. التالي L10N-05 لحصر البيانات القديمة والانتقال والتراجع. [الدفعة](09-settings/content-presentation-config-contracts.md#a14-l10n-07--إدارة-الترجمة-وقرار-إتاحة-الإنجليزية).

### A14-L10N-08 — انتقال البيانات القديمة وصيانة التعريب

- 2026-12-10 UTC، ChatGPT، parent `6d21c01ae5a4b4936f6a265aa99a65ded2eafb70`، source `55e286591ac09b60129153c364212d4d5f1067aa`. ثُبت تطابق dump الأصل والتطبيق، وفُحصت 59 هوية جدول و764 عمودًا وأربع هويات تحرير. أضيف عقد ترتيب الانتقال، تشغيل جاف ومراجعة تعارضات وسلامة الروابط والطلبات وإثبات التراجع مع الحفاظ على التعديلات اللاحقة. لا تنفيذ ترحيل أو DB. التالي L10N-06 لمصفوفة القبول وحزمة التسليم. [الدفعة](09-settings/ARABIC-FIRST-LOCALIZATION-PLAN.md#a14-l10n-08--انتقال-المحتوى-القديم-والتراجع).

### A14-L10N-09 — تسليم خطة التنفيذ ومصفوفة قبول التعريب

- 2026-12-10 UTC، ChatGPT، parent `e023f68b0e3597d60e0947c7d9b2ee15ebd10e96`، source `55e286591ac09b60129153c364212d4d5f1067aa`. أُنجز L10N-06 بتسليم سبع وحدات تنفيذ مع التبعيات وشروط القبول. توسع دليل إطار API وسجل L10N-API-01. أعيدت أدوات بحث الكتالوج والسلة/الشراء في Node وتطابقت النتائج. أعيدت نقطة الاستكمال العامة إلى A14-RUNTIME-ACCEPTANCE المشروطة. [حزمة التسليم](16-proposals/arabic-first-localization-handoff.md).

### A14-L10N-10 — توثيق المعيار الثنائي وتسليم العمل

- 2026-12-14 UTC، ChatGPT. حُفظ توجيه المالك بإتاحة العربية والإنجليزية فقط وتغطية المحتوى والواجهات والرسائل والقوالب والإشعارات والبيانات. رُبط نطاق التنفيذ بفرع الصيانة ومعايير قبول تجربة التبديل والترقية. [مهمة Dot](16-proposals/DOT-LINKSOFT-BILINGUAL-HANDOFF-AR.md).
