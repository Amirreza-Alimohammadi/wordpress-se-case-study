<div dir="rtl">

# تحلیل، طراحی و پیاده‌سازی سامانه‌های فروشگاهی تحت وب با رویکرد مهندسی نرم‌افزار

پروژه عملی درس **مهندسی نرم‌افزار** — دانشکده فنی و مهندسی، گروه مهندسی کامپیوتر، **دانشگاه تربت حیدریه** (پاییز ۱۴۰۵)  
**استاد درس:** مهندس حامد غضنفری  

### اعضای تیم و نقش‌ها
- **امیررضا علی محمدی** ([@Amirreza-Alimohammadi](https://github.com/Amirreza-Alimohammadi)) — معمار فنی، طراحی فرانت‌اند (ARWP)، توسعه PHP/Python، دیتابیس، کارایی و ممیزی امنیتی
- **بلال محمد نیا** ([@BalalIt](https://github.com/BalalIt)) — تحلیلگر سیستم، کشف نیازمندی‌ها، تحلیل PIECES، نمودار Use Case و مستندسازی

---

## معرفی پروژه (مطالعه موردی ۳ سامانه عملیاتی روی هسته مشترک)

در این پروژه، به‌جای نگاه صرفاً ظاهری به طراحی سایت، سه سامانه فروشگاهی واقعی با مدل‌های کسب‌وکار متفاوت بر پایه قواعد **مهندسی نرم‌افزار (SDLC، مدل RAD با قاعده ۹۰/۱۰، مدل افزایشی، ضوابط کیفیت، طراحی دیتابیس و ممیزی امنیتی)** تحلیل، طراحی و پیاده‌سازی شده‌اند:

1. **داریوش ریموت (`dariushremote.com`) — پروژه محوری:** سامانه کاتالوگی تخصصی فروش ریموت، کاور ریموت، کی‌لس استارتر، ایموبلایزر، کلید خام، دزدگیر و ردیاب خودرو برای بیش از ۷۰ برند (سابقه فعالیت از ۱۳۸۳ در شاهرود + ارسال سراسری). شامل ۲۴ محصول فعال، ۱۰ دسته‌بندی اصلی با تصاویر WebP، ۱۴ برند فعال در تاکسونومی بومی `product_brand`، ۶ مقاله تخصصی، ۴ اسنیپت PHP در WPCode، فایل `llms.txt` و امتیاز **Google PageSpeed: موبایل ۹۰ / دسکتاپ ۱۰۰ / سئو ۱۰۰**.
2. **بیگ‌مکس (`bigmax.ir`) — پروژه مکمل اول:** فروشگاه ۹-دسته‌ای محصولات ساده (دیجیتال، زیبایی مو، آرایشی، بهداشت و مراقبت، خانه و آشپزخانه، سفر و کمپینگ، عطر و ادکلن، اکسسوری، ماساژ) با کش `LiteSpeed 7.9.5`، احراز هویت ۵ مرحله‌ای OTP، نماد اعتماد (Enamad) و یکپارچه‌سازی وب‌سرویس پترن «ملی پیامک».
3. **هربیو (`herbbio.ir`) — پروژه مکمل دوم:** فروشگاه تخصصی سبزیجات تازه ایرانی، مدیترانه‌ای و گل‌های خوراکی با مدل محصولات متغیر وزن‌محور (`pa_وزن`: ۱۰۰ گرم تا ۲ کیلوگرم)، خوشه‌های محتوایی سئو و کش `LiteSpeed 7.9.5`.

---

## ۱. نتایج سنجش کارایی (Efficiency) در داریوش ریموت پس از بازطراحی فرانت

| معیار Google PageSpeed Insights | موبایل (Mobile) | دسکتاپ (Desktop) |
| :--- | :---: | :---: |
| **Performance (سرعت بارگذاری)** | **۹۰** (سبز) | **۱۰۰** (سبز کامل) |
| **Best Practices** | **۱۰۰** (سبز کامل) | **۱۰۰** (سبز کامل) |
| **SEO** | **۱۰۰** (سبز کامل) | **۱۰۰** (سبز کامل) |
| **Accessibility** | **۸۸** | **۸۸** |

---

## ۲. تحلیل انگیزه‌های پروژه با چارچوب PIECES

| معیار PIECES | مصداق اجرایی در ۳ سامانه |
| :--- | :--- |
| **Performance (کارایی)** | بازطراحی فرانت صفحه اصلی داریوش ریموت از صفر، کاهش حجم تصاویر تا ۸۸.۹٪ با Python WebP، کش WP Rocket و LiteSpeed 7.9.5 و رسیدن به امتیاز ۹۰ موبایل / ۱۰۰ دسکتاپ |
| **Information (اطلاعات)** | معماری دوقطبی دیتابیس در داریوش ریموت (۱۰ دسته کالا + ۷۱ برند در `product_brand` + ویژگی `car-model`) + `noindex` خودکار برندهای خالی برای حفظ کیفیت ایندکس |
| **Economics (اقتصادی)** | کاهش شدید هزینه/زمان توسعه با مدل RAD (قانون ۹۰/۱۰) و کوتاه‌سازی متن ثابت پیامک سفارش BigMax از ۱۲۵ به ۴۳–۵۱ کاراکتر |
| **Control (کنترل و امنیت)** | توکن‌های `WordPress Nonce` ضد CSRF، بستن `xmlrpc.php` و حذف تگ افشای نسخه در WPCode، محدودیت آپلود فایل (1MB، jpeg/png) و سیاست `robots.txt` |
| **Efficiency (راندمان)** | اتوماسیون ورود ۷۱ برند با اسکریپت PHP (`admin_init`) و پردازش دسته‌ای تصاویر، تامبنیل‌ها و لوگوها با Python (`Pillow` & `NumPy`) |
| **Services (خدمات)** | جستجوی ۲۴ ساعته سراسری، حالت کاتالوگ استعلام تلفنی، احراز هویت OTP و آماده‌سازی کامل برای موتورهای هوش مصنوعی (`robots.txt` + `llms.txt` + JSON-LD) |

---

## ۳. مقایسه معماری واقعی ۳ پروژه (مصداق Reusability)

| بُعد معماری | داریوش ریموت (`dariushremote.com`) | بیگ‌مکس (`bigmax.ir`) | هربیو (`herbbio.ir`) |
| :--- | :--- | :--- | :--- |
| **نسخه‌های هسته** | WP 7.2 + WooCommerce 11.4.1 + Elementor 4.4.4 + WoodMart 8.6.14 | WP 7.2 + WooCommerce 11.4.1 + Elementor 4.4.4 + WoodMart 8.6.14 | WP 7.2 + WooCommerce 11.2.3 + Elementor 4.3.6 (`isDebug: true`) + WoodMart 8.5.5 |
| **مدل داده محصول** | حالت کاتالوگ (`catalog-mode-on`) + ۱۰ دسته + ۷۱ برند (`product_brand`؛ ۱۴ برند فعال) | محصول ساده (`product-type-simple`) + ۹ دسته + جدول `shop_attributes` | محصول متغیر (`product-type-variable`) + ویژگی سراسری `pa_وزن` |
| **موتور کش و کارایی** | WP Rocket (Used CSS + Delay JS + Exclude LCP Hero) | LiteSpeed Cache 7.9.5 + بارگذاری قطعه‌ای CSS + WebP | LiteSpeed Cache 7.9.5 + QUIC.cloud UCSS + Speculation Rules |
| **بک‌اند و API** | ۴ اسنیپت فعال WPCode PHP، فرم CF7، سیستم تیکت | ماشین حالت ۵ مرحله‌ای OTP، Sourcebuster، وب‌سرویس ملی پیامک | OTP (`w-plus.js`)، CF7 REST API، AJAX محصولات اخیر |
| **اسکیما و AI/GEO** | Yoast 29.1 + `AutoPartsStore`/`LocalBusiness` (`foundingDate: 2004`) + `llms.txt` | Yoast 29.1 (چراغ سبز صفحه اصلی و برگه‌ها) + اینماد | Yoast 29.1 پایه + خوشه‌های محتوایی ۳۵۰۰ کلمه‌ای |

---

## ۴. نمودار موارد کاربری (Use Case Diagram)

```mermaid
flowchart LR
    Customer([مشتری / خریدار])
    Admin([مدیر / اپراتور فروشگاه])
    SMS([وب‌سرویس پیامکی / OTP])
    Bots([گوگل و خزنده‌های AI])

    subgraph System [محدوده سامانه فروشگاهی]
        UC1((جستجو و فیلتر بر اساس دسته، برند و ویژگی فنی))
        UC2((مشاهده محصول، انتخاب وزن متغیر یا استعلام تلفنی))
        UC3((احراز هویت OTP و ثبت سفارش))
        UC4((مدیریت ۱۰ دسته، ۷۱ برند، محتوا و سئو))
        UC5((ارسال پیامک پترن وضعیت سفارش و ارائه JSON-LD و llms.txt))
    end

    Customer --- UC1
    Customer --- UC2
    Customer --- UC3
    Admin --- UC4
    UC3 -.->|رویداد تغییر وضعیت سفارش| UC5
    UC5 --- SMS
    UC5 --- Bots
```

---

## ۵. ساختار مخزن (Repository Structure)

```text
wordpress-se-case-study/
├── README.md                              # مستند جامع پروژه
├── LICENSE                                # مجوز متن‌باز MIT
├── .gitignore                             # تنظیمات Git
├── docs/
│   ├── SRS-Summary.md                     # مستند خلاصه نیازمندی‌ها، امکان‌سنجی و مدل فرآیند
│   ├── UseCase-Diagram.md                 # نمودار Use Case و مستندسازی گام‌به‌گام سناریوها
│   └── Security-and-Maintenance-Audit.md  # ممیزی امنیتی واقعی و باگ‌های فاز نگهداری
├── backend-php/
│   ├── schema-autoparts.php               # اسنیپت PHP تزریق JSON-LD اختصاصی داریوش ریموت
│   ├── catalog-mode-call-price.php        # اسنیپت PHP حالت کاتالوگ «تماس بگیرید»
│   ├── empty-brands-noindex.php           # اسنیپت PHP اعمال noindex خودکار روی برندهای خالی
│   ├── brand-importer.php                 # اسکریپت ورود انبوه ۷۱ برند به product_brand + اتصال لوگو
│   └── security-hardening.php             # اسنیپت مقاوم‌سازی امنیتی (بستن xmlrpc و حذف generator)
├── scripts-python/
│   ├── brand_logos_pillow.py              # استانداردسازی لوگوهای برند (150x150، رنگ #2D318A، زیر 10KB)
│   ├── category_thumbs_webp.py            # تبدیل تامبنیل دسته‌بندی‌ها به 800x800 WebP
│   └── banners_webp_badge.py              # تبدیل بنرها به 1200x675 WebP + نشان شیشه‌ای لوگو
└── config/
    ├── robots.txt                         # سیاست خزش امنیتی و مجوز خزنده‌های هوش مصنوعی (GEO/LLMO)
    ├── llms.txt                           # فایل معرفی ساختاریافته داریوش ریموت برای LLMها
    └── sms-patterns-bigmax.md             # مستند یکپارچه‌سازی پترن‌های وب‌سرویس ملی پیامک
```

---

## ۶. راهنمای اجرا و استفاده

### اجرای اسنیپت‌های بک‌اند (PHP — WPCode)
1. افزونه **WPCode** را در پیشخوان وردپرس نصب و فعال کنید.
2. فایل‌های پوشه `backend-php/` را به‌صورت **PHP Snippet** جداگانه (بدون تگ `<?php` خط اول) روی حالت `Run Everywhere` فعال نمایید.
3. فایل `brand-importer.php` یک‌بارمصرف است و پس از فراخوانی مسیر `/wp-admin/?dr_import_brands=run` توسط مدیر باید فوراً غیرفعال/حذف شود.

### اجرای اسکریپت‌های اتوماسیون رسانه (Python)
```bash
pip install pillow numpy
python scripts-python/category_thumbs_webp.py --input ./input_images --output ./output_webp
python scripts-python/banners_webp_badge.py --bg banner.jpg --logo logo.png --out banner_final.webp
```

</div>
