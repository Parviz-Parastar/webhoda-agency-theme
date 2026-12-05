# WEBHODA — Artistic Design System | v0.1

- تاریخ: 2026-12-03
- وضعیت: پیشنهاد کارشناسی، در انتظار تأیید مالک؛ نه مصوبه رسمی
- مبنای تاریخی: شش سند 2026-12-03 و Checkpoint 2ee00aa. مبنای جاری: af17607، مصوبات ۵ دسامبر و گزارش ممیزی UI/UX همان روز؛ [دفتر وضعیت](../../../../project-management/PROJECT-STATUS.md). این هم‌راستاسازی مجوز اجرا نیست.
- محدوده: تکامل Design System موجود، نه بازطراحی کلی یا تغییر معماری

## 1. جهت هنری
Persian Digital Elegance (عنوان مفهومی پیشنهادی، نه شعار یا لوگوی جدید). الهام از ظرافت تذهیب هرات، نقوش گیاهی و کتاب‌آرایی تبریز و هندسه معماری صفوی اصفهان؛ بازآفرینی معاصر، نه تقلید بنای مذهبی یا نسخه خطی. هنر در خدمت شناخت خدمات و اعتماد و تبدیل مخاطب به مشتری است. هندسه منظم، فضای خالی کافی، رنگ محدود و تایپوگرافی خوانا مقدم بر تراکم نقوش هستند. از متن مقدس به عنوان تزئین رابط تجاری استفاده نشود. معنای نقوش برای خدمات تفسیر طراحی معاصر است.

## 2. دستور زبان بصری
- فرم: قوس و ایوان در قاب بزرگ و Hero، نه هر کارت. مقرنس فقط در تصویرسازی شاخص.
- هندسه: شبکه هشت‌پر مشترک، گره‌چینی برای نظم، نشان، مسیر و حاشیه.
- آرایه: تذهیب انتخابی، اسلیمی برای گردش، ختایی برای رویش، شمسه برای مرکزیت، ترنج/لچک برای قاب.
- روایت: تشعیر و نگارگری در درباره ما و تصویرسازی شاخص؛ نه فرم و دکمه.
- تعامل: HTML معنایی، تایپوگرافی مدرن، CSS و JavaScript موجود.

سطوح راهنمای طراحی (نه الزام به ثبت Block Style جدید): L0 Functional برای کنترل‌ها؛ L1 Refined برای عنوان و کارت کوچک؛ L2 Signature برای خدمات و فرایند؛ L3 Showcase برای Hero و روایت شاخص. از 3 Block Style موجود استفاده یا تطبیق داده شود. نسبت درصدی ثابت مدرن/سنتی حذف می‌شود. در هر ترکیب یک نقش غالب و حداکثر یک خانواده مکمل؛ لوگوی BRAND-008 ثابت.

## 3. ماتریس کامپوننت‌ها
| کامپوننت | نقش غالب | روش | سطح |
|---|---|---|---|
| Header/Footer | هندسه محدود؛ اسلیمی محدود در فوتر | CSS/SVG | L1 |
| Menu/Search/Breadcrumb/Buttons/Forms/FAQ | مدرن | HTML/CSS | L0 |
| H1/Hero داخلی | قوس و نقش اختصاصی | SVG یا WebP مستقل از متن | L3 |
| عنوان بخش | سرلوح خطی و شمسه | SVG/CSS | L1 |
| Service card | گره هشت‌پر و لچک | CSS/SVG | L2 |
| کارت مزایا/چالش‌ها | هندسه ساده | CSS | L1 |
| Process | شبکه هندسی و شماره | CSS/SVG | L2 |
| Portfolio | لچک ظریف، اولویت تصویر واقعی | CSS/SVG | L1 |
| Why/Trust | تذهیب انتخابی و اسلیمی | CSS/SVG | L2 |
| CTA | اسلیمی کناری، مرکز خلوت | CSS/SVG | L2 |
| About | تشعیر و روایت معاصر | WebP/SVG | L3 در تصویر شاخص |
| Article | کتاب‌آرایی ساده و ختایی محدود | CSS/SVG | L1 |
| Contact/Search/Privacy | عملکردی | HTML/CSS | L0 |
| 404 | تصویر مسیر و قوس | WebP/SVG | L1 |

Home فعلاً بدون تغییر. در صفحات خدمت: Breadcrumb L0، Hero L3، معرفی/مخاطب/چالش L1، زیرخدمات L2، مزایا L1، فرایند L2، FAQ L0، خدمات مرتبط/CTA L2. همه متن‌ها و ترتیب بخش‌ها قابل ویرایش مستقل در Gutenberg.

## 4. شخصیت هشت حوزه (پیشنهاد هنری؛ معماری خدمات پذیرفته‌شده)
| ID | خدمت | نقش اختصاصی پیشنهادی | تصویر مفهومی |
|---|---|---|---|
| 61 | طراحی و توسعه وب‌سایت | گره هشت‌پر | معماری رابط وب و شبکه |
| 62 | سئو | شمسه شعاعی | کشف اطلاعات و مسیر رشد |
| 63 | محتوا و دیجیتال مارکتینگ | ختایی و اسلیمی | جریان ارتباط و خلاقیت |
| 64 | هویت و توسعه برند | ترنج و تذهیب | شکل‌گیری هویت بصری |
| 65 | فروش و CRM | اسلیمی پیوسته | شبکه ارتباط مشتری |
| 66 | هوش مصنوعی و اتوماسیون | گره چندضلعی | شبکه و الگوریتم |
| جدید، پیشنهادی | استراتژی، سودآوری و توسعه کسب‌وکار | شمسه و هندسه شعاعی | مسیر تصمیم و رشد |
| جدید، پیشنهادی | تجارت الکترونیک و مدیریت فروشگاه | طاق‌های متوالی بازار | گردش کالا و تجارت |

IDها طبق گزارش Codex هستند، نه مشاهده مستقیم. عنوان و slug واقعی از inc/services-data.php و دیتابیس خوانده شوند. ساختار، پالت، تایپوگرافی، کارت و CTA مشترک بماند. هیچ خدمت Ready اعلام نشود.

## 5. رنگ و تایپوگرافی
پالت مصوب حفظ شود: Navy #111C32، Ivory #F4EBDD، Gold #C6A15B، Turquoise #176F70، Burgundy #8E493C، Charcoal #29272A. نقش رنگ‌ها: Navy سطح تیره و متن؛ Ivory سطح روشن؛ Gold تزئین و دکمه با متن Navy؛ Turquoise اقدام/لینک روی Ivory؛ Burgundy تأکید محدود؛ Charcoal متن. نسبت کنتراست محاسبه‌شده (رنگ تخت بدون opacity): Navy/Ivory 14.38، Charcoal/Ivory 12.54، Gold/Navy 7.00، Turquoise/Ivory 5.01، Burgundy/Ivory 5.61، Gold/Ivory 2.05، Gold/Turquoise 2.44. دو مورد آخر برای متن یا مرز ضروری کنترل مجاز نیستند. کنتراست واقعی روی تصویر/hover/focus جداگانه آزموده شود.

مقادیر پیشنهادی نمونه (نه تغییر فوری): متن فارسی 18px معادل 1.125rem و line-height 1.8؛ H1 32–56px، H2 26–40px، H3 20–26px، متن ثانویه 16px، عرض خواندن تقریبی 60–75 نویسه با تست فارسی. فاصله‌ها 4/8/12/16/24/32/48/64/96px؛ padding کارت 20–32px؛ touch target هدف 44×44 CSS px؛ حاشیه 1–2px در اندازه نهایی. مطابق TYPE-001 فونت فارسی Estedad و جایگزین Vazirmatn، لاتین Inter و جایگزین Plus Jakarta Sans؛ فونت واقعی و مجوز بررسی شوند. تغییر فونت نیازمند مجوز است. فونت محلی WOFF2 با مجوز؛ بدون CDN اجباری. نستعلیق فقط اثر هنری کوتاه، نه UI. RTL/LTR با logical properties؛ از letter-spacing تزئینی فارسی پرهیز شود.

## 6. دارایی‌ها و ابزار
اولویت: موجودی assets/images/ornaments و استایل‌های واقعی. مدل دارایی پیشنهادی: master SVG قابل ویرایش خارج قالب؛ نسخه SVG پاک‌سازی‌شده در قالب؛ WebP برای تصاویر پیچیده؛ PNG فقط برای نیاز واقعی. خانواده اولیه در صورت نبود نمونه مناسب: girih-8-badge، girih-border، shamsa-divider، tazhib-corner، eslimi-side، khataei-accent، arch-frame. این نام‌ها پیشنهادی هستند؛ از فایل موجود استفاده شود. SVG فاقد script/event handlers/foreignObject/منابع خارجی و شناسه متداخل. تزئینات با CSS یا alt خالی/aria-hidden؛ متن و CTA واقعی HTML. تصاویر محتوایی از Media Library. از فایل خارجی با مجوز نامشخص، hotlink، SVG upload عمومی و محتوای ساختگی پرهیز شود.

ابزار پیشنهادی: Inkscape برای رسم هندسی و Bézier و master vector، مرورگر DevTools برای QA، Gutenberg برای مدیریت محتوا، Codex برای ادغام. Figma/Penpot فقط در صورت نیاز به طراحی مفهومی؛ SVGO اختیاری خارج فرآیند build، پس از تأیید نیاز؛ ImageGen برای پیش‌طرح هنری، نه SVG دقیق یا کد تولیدی. برای تذهیب پیچیده، بازبینی هنرمند متخصص ترجیح دارد. منبع، مجوز، پدیدآورنده و تغییرات هر دارایی ثبت شود. نمونه‌های Met فقط در صورت علامت Open Access/CC0 برای استفاده مستقیم.

## 7. معماری فنی و بودجه
Classic PHP + Gutenberg و CSS اختصاصی ثابت. بررسی و تکامل ornaments.css، components.css، patterns.css، service-detail.css و assets/images/ornaments؛ توکن‌های واقعی موجود حفظ و از تعریف موازی جلوگیری شود. CSS scoped، logical properties، pseudo-elements غیرتعاملی، pointer-events:none، فضای امن مستقل متن؛ بدون fixed height برای متن، بدون overflow:hidden سراسری برای پنهان کردن خطا. CSS صفحات خدمت فقط در محدوده نیاز و ویرایشگر مرتبط؛ register_block_style و enqueue_block_assets مطابق نسخه واقعی WP و hookهای فعلی. theme.json گزینه بررسی جداگانه، نه الزام. بدون CPT/افزونه/Build Tool جدید.

بودجه پیشنهادی برای پایلوت: SVG ساده کمتر از 8KB، پیچیده کمتر از 25KB، افزایش انتقال تزئینات در یک صفحه کمتر از 60KB، Hero داخلی در حدود 150–250KB اگر تصویر لازم باشد، CSS افزوده کمتر از 10KB فشرده؛ این‌ها اهداف اولیه پروژه‌اند نه استاندارد رسمی. اندازه واقعی و کیفیت بررسی شود؛ Home Hero موجود 635308 بایت فعلاً دست‌نخورده. LCP هدف <=2.5s، INP <=200ms، CLS <=0.1 در صدک 75 داده کاربران واقعی پس از انتشار؛ LocalWP فقط آزمایشگاه و مقایسه قبل/بعد است. تصویر LCP lazy نشود؛ تصاویر پایین صفحه lazy و دارای ابعاد باشند. انیمیشن تزئینی پیش‌فرض ندارد؛ reduced motion رعایت شود.

## 8. پایلوت و QA
پیشنهاد جاری پس از ممیزی: 61 مرجع بصری و 65 نمونه فروش‌محور مکمل؛ فقط پس از تأیید محتوا، معماری اطلاعات و محدوده اجرا. شواهد ممیزی در دفتر وضعیت ثبت‌اند؛ ممیزی عمومی تکرار نشود. آزمون‌های قبلی زیر برای 61 حفظ شوند و در صورت تصویب پایلوت به 65 و سپس حوزه‌های دیگر تعمیم یابند.
1. مالک ظاهر Draft 61 را بررسی کند. Codex فقط فایل‌های مرتبط، Styleها، دارایی‌ها، توکن‌ها و DOM واقعی را بخواند. پیش‌طرح محدود Hero، عنوان، کارت و CTA؛ بدون تغییر فایل/DB تا تأیید.
2. پس از تأیید مالک، بکاپ فایل‌ها/محتوای مرتبط خارج repo؛ پیاده‌سازی محدود در قالب مشترک با scope مناسب؛ اگر لازم است فقط Draft 61 با مجوز تغییر کند. از کد موجود استفاده شود. Home ID14، Services ID17، لوگو، Header/Footer، Why، inc/contact-form.php، تغییرات Working Tree و 14 Pattern/3 Block Style قبلی محافظت شوند.
3. تست Draft 61 در 320/375/768/1366/1440، zoom 200 و reflow 400 درصد، keyboard/focus، contrast 4.5:1 متن عادی و 3:1 متن بزرگ و اجزای ضروری غیرمتنی، عدم تداخل تزئین و متن، RTL و LTR در صورت وجود، یک H1، Gutenberg واقعی، نبود Invalid Block، مقایسه Home/Services قبل و بعد، PHP syntax/scoped diff و خطاهای مرورگر. WCAG 2.2 AA هدف است نه ادعای انطباق. تصاویر قبل/بعد و نتایج PASS/FAIL/BLOCKED/NOT TESTED.
4. بعد از تأیید طراحی پایلوت مشترک 61/65، توسعه همان خانواده به سایر پیش‌نویس‌ها و دو حوزه پیشنهادی فقط در محدوده مجاز با اختلاف نقش محدود. هیچ انتشار/لینک عمومی/Commit/Push بدون تأیید جداگانه. پرداخت عمومی پس از تکمیل صفحات دیگر.

## 9. منابع پژوهش
- UNESCO, Art of illumination: https://ich.unesco.org/en/RL/art-of-illumination-tzhib-tazhib-zarhalkori-tezhip-naqqoshlik-01981
- Encyclopaedia Iranica, Decoration: https://www.iranicaonline.org/articles/decoration/
- Manuscript illumination: https://www.islam.museum/en/practice/manuscript-illumination-tazhib/
- Met, Geometric Design: https://www.metmuseum.org/met-publications/islamic-art-and-geometric-design-activities-for-learning
- Met, Herat opening page: https://www.metmuseum.org/art/collection/search/455039
- Smithsonian, manuscript border: https://asia.si.edu/explore-art-culture/collections/search/edanmdm%3Afsg_S1986.156/
- Met Open Access: https://www.metmuseum.org/hubs/open-access
- NN/g: https://www.nngroup.com/articles/principles-visual-design/ ; https://www.nngroup.com/articles/minimize-cognitive-load/ ; https://www.nngroup.com/articles/aesthetic-usability-effect/
- WCAG 2.2: https://www.w3.org/TR/WCAG22/ ; decorative images: https://www.w3.org/WAI/tutorials/images/decorative/
- WordPress: https://developer.wordpress.org/themes/global-settings-and-styles/introduction-to-theme-json/ ; https://developer.wordpress.org/themes/features/block-style-variations/ ; https://developer.wordpress.org/block-editor/how-to-guides/enqueueing-assets-in-the-editor/
- Web Vitals: https://web.dev/articles/vitals
- Vazirmatn: https://github.com/rastikerdar/vazirmatn
- SVGO: https://svgo.dev/

## 10. محدودیت و وضعیت
این سند توصیه است. فایل زنده Windows، Diff نهایی و ظاهر فعلی Draftها مستقلاً مشاهده نشده‌اند. تست کد و اجرای PowerShell در Windows انجام نشده. هیچ تغییر در سایت، Git، دیتابیس، Vault یا تصمیم رسمی صورت نگرفته است. نسبت‌های پیشنهادی، بودجه‌ها و نام‌ها باید در پایلوت ارزیابی و توسط مالک تأیید شوند.

## DESIGN-005

[دفتر تصمیمات](../../../../project-management/DECISIONS.md#design-005) مجموعهٔ WEBHODA Persian Ornament Catalog را مرجع اصلی هنری نقوش معرفی می‌کند. مبنای زیر برای چهار بازسازی پایلوت پیش‌نویس ۶۱ است. سایر بخش‌های این سند راهنمای طراحی پیشنهادی‌اند.

| جایگاه | فایل کاتالوگ مصوب | نمونه | SVG |
|---|---|---|---|
| گوشهٔ کارت | WEBHODA Persian Ornament Catalog-1.png | ۰۱، گوشهٔ بزرگ بالا-چپ | `catalog-card-01.svg` |
| سرلوح | WEBHODA Persian Ornament Collection-4.png | H-03، نمونهٔ روشن | `catalog-heading-h03.svg` |
| قاب Hero | WEBHODA Persian Hero & CTA Catalog-6.png | ردیف ۱، نمونهٔ میانی | `catalog-hero-01.svg` |
| تزئین CTA | WEBHODA Persian Hero & CTA Catalog-6.png | ردیف ۱، لچک بالای نمونهٔ سمت راست | `catalog-cta-01.svg` |

بازسازی با هندسهٔ تکرارپذیر، رنگ تخت و فضای منفی انجام شده است. تناسب بیرونی، شمسه و آرایش کلی لچک‌ها حفظ شده‌اند. چینش ریزکاشی‌ها، ضخامت خطوط و گره میانی سرلوح تقریبی‌اند و به داوری هنری مالک نیاز دارند.
