<?php
require_once 'includes/functions.php';

// Get main news data
$mainNews = getMainNews();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>القنصلية العامة لجمهورية السودان - أسوان</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="stylehome.css">
</head>

<body>
    <!-- Header -->
    <header>
        <div id="templatemo_menu">
            <img src="images/LogoWeb.png" style="width:100%">
        </div>
        <div class="container">
            <div class="header-top">
                <!-- محتوى الهيدر -->
            </div>

            <nav>
                <div class="container nav-container">
                    <button class="mobile-menu-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <ul class="main-menu">
                        <li><a href="index.html">الرئيسية</a></li>
                        <li class="dropdown">
                            <a href="#">الخدمات الالكترونية <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">

                                <!-- رابط تجريبي -->
                                <li class="dropdown">
                                    <a href="#">قسم الجوازات والسجل المدني <i class="fas fa-chevron-left"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="pass.html">تجديد واستخراج الجوازات</a></li>
                                        <li><a href="pass.html">شهادات الميلاد والإفادات</a></li>
                                        <li><a href="pass.html">إفادات الرقم الوطني</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#">الخدمات القنصلية <i class="fas fa-chevron-left"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="Cansulate.html">التوكيلات</a></li>
                                        <li><a href="Cansulate.html">التوثيقات</a></li>
                                        <li><a href="Cansulate.html">عقود الزواج</a></li>
                                        <li><a href="Cansulate.html">الخطابات والشهادات</a></li>
                                    </ul>
                                </li>
                            </ul>


                        <li class="dropdown">
                            <a href="#">عن السودان <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="#">نبذة عن السودان</a></li>
                                <li><a href="#">الشعار الوطني</a></li>
                                <li><a href="#">الموقع الجغرافي</a></li>
                                <li><a href="#">السكان</a></li>
                                <li><a href="#">إرشادات عامة</a></li>
                                <!-- رابط تجريبي -->

                            </ul>



                        <li><a href="#">أخبار السودان</a></li>
                        <li><a href="ContactUS.html">تواصل معنا</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Marquee -->
    <div class="marquee-container">
        <marquee height="50" direction="right" bgcolor="blue" loop="1000" onmouseover="this.stop();"
            onmouseout="this.start();">
            <font size="6" color="white" style="font-family:times new roman;">
                يسر القنصلية ان تزف التهنئة للشعب السوداني عامة والجالية السودانية بمحافظات جنوب مصر باسوان خاصة بمناسبة
                عيد الفطر المبارك والتهنئة بالانتصارات الاخيرة بولاية الخرطوم وتطهيرها من دنس المليشيا المتمردة *** كما
                يسرها ان تعلن للمواطنين المقيمين في اسوان: بدء التسجيل للبطاقة العلاجية المخفضة (عافية) التسجيل بالرابط
                في الاسفل**** ويجرى الترتيب حالياً لاضافة خدمة الفيش
            </font>
        </marquee>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h3><?php echo $mainNews ? h($mainNews['title']) : 'العنوان الرئيسي للخبر العام'; ?></h3>
                    <span><?php echo $mainNews ? formatArabicDate($mainNews['news_date']) : 'التاريخ الرئيسي للخبر العام'; ?></span>
                </div>
                <div class="card-body">
                    <?php if ($mainNews && $mainNews['image_path']): ?>
                        <img src="<?php echo h($mainNews['image_path']); ?>" style="width:100%" alt="<?php echo h($mainNews['title']); ?>" class="card-img">
                    <?php else: ?>
                        <img src="images/FirstSudanese.jpeg" style="width:100%" alt="القنصل العام" class="card-img">
                    <?php endif; ?>
                    
                    <div class="more-text">
                        <p><?php echo $mainNews ? nl2br(h($mainNews['content'])) : 'نص الخبر العام'; ?></p>
                        
                        <?php if ($mainNews && $mainNews['video_path'] && file_exists($mainNews['video_path'])): ?>
                            <video controls style="width:100%; max-height:300px;">
                                <source src="<?php echo h($mainNews['video_path']); ?>" type="video/mp4">
                                <source src="<?php echo h($mainNews['video_path']); ?>" type="video/ogg">
                                متصفحك لا يدعم تشغيل الفيديو.
                            </video>
                        <?php elseif ($mainNews && $mainNews['video_path']): ?>
                            <video controls style="width:100%; max-height:300px;">
                                <source src="<?php echo h($mainNews['video_path']); ?>" type="video/mp4">
                                متصفحك لا يدعم تشغيل الفيديو.
                            </video>
                        <?php endif; ?>

                        <p>لتحميل الخبر <a href="Exe/SPINE6.exe"><strong>التحميل</strong></a></p>
                    </div>
                    <a class="read-more" onclick="toggleReadMore(this)">اقرأ المزيد <i
                            class="fas fa-arrow-left"></i></a>
                </div>
            </div>

            <h2 class="section-title">آخر الأخبار والنشاطات</h2>

            <div class="content-grid">
                <div class="main-column">


                    <!-- News Slider -->
                    <div class="news-slider">
                        <div class="slides-container">


                            <div class="slide">
                                <img src="images/conference.png" width=90% height=30% alt="مؤتمر صحفي">
                                <div class="slide-content">
                                    <h3>القنصلية العامة تعقد مؤتمراً صحفياً</h3>
                                    <p>عقد سعادة القنصل العام بمحافظات جنوب مصر بأسوان السيد عبد القادر عبد الله مؤتمراً
                                        صحفياً لتوضيح الانتهاكات التي قامت بها مليشا الدعم السريع ضد الشعب السوداني
                                        والقوات المسلحة.</p>
                                    <video controls>
                                        <source src="video/SPINE61.mp4" type="video/mp4">
                                        <source src="movie.ogg" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                    <p>لتحميل الخبر <a href="Exe/SPINE6.exe"><strong>التحميل</strong></a></p>
                                </div>
                            </div>

                            <div class="slide">
                                <img src="images/WHO.JPG" alt="منظمة الصحة العالمية">
                                <div class="slide-content">
                                    <h3>منظمة الصحة العالمية في ضيافة القنصلية</h3>
                                    <p>استضافت قاعة القنصلية السودانية بمحافظات جنوب مصر لقاءاً بين وفد من منظمة الصحة
                                        العالمية مع قيادة مبادرة الاشقاء المصرية السودانية لدعم واسناد الاسر السودانية.
                                    </p>
                                    <p>وقدم الوفد تنويراً عن الخدمات التي تقدمها منظمة الصحة بالتعاون مع مستشفيات اسوان
                                        فيما يتعلق بعلاج امراض الكلى والمساهمة في علاج بعض الامراض الأخرى واجراء
                                        العمليات الجراحية.</p>
                                    <p>وتحدث خلال اللقاء السيد اللواء عادل محجوب رئيس المبادرة وتقدم بالشكر لاعضاء وفد
                                        منظمة الصحة ووعد بوضع جميع أعضاء المبادرة في خدمة تسهيل وصول الخدمات لمستحقيها
                                        وتقديم الدعم والاسناد اللازم لهم.</p>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="images/Traditions.JPG" alt="مهرجان نحمي تراثنا">
                                <div class="slide-content">
                                    <h3>مهرجان نحمي تراثنا</h3>
                                    <p>قام وفد من القنصلية السودانية بمحافظات جنوب مصر بزيارة المشاركين في مهرجان نحمى
                                        تراثنا الذى أقيم في اسوان في الفترة من 12 الى 21 ديسمبر 2024.</p>
                                    <p>وقد عبر السودانيون المشاركون في المهرجان عن سعادتهم وفخرهم بالمشاركة في هذا
                                        الهرجان لدعم التراث السوداني وتقديم الموروثات السودانية والتعريف بها في المحافل
                                        الدولية.</p>
                                    <p>لمشاهدة حفل توزيع الشهادات <a
                                            href="Exe/Treasure.exe"><strong>التحميل</strong></a></p>
                                </div>
                            </div>
                        </div>

                        <div class="slider-controls">
                            <button class="slider-btn prev"><i class="fas fa-chevron-right"></i></button>
                            <button class="slider-btn next"><i class="fas fa-chevron-left"></i></button>
                        </div>
                    </div>




                    <!-- باقي المحتوى -->
                    <div class="card">
                        <div class="card-header">
                            <h3>كلمة القنصل العام</h3>
                            <span>نوفمبر 1, 2024</span>
                        </div>
                        <div class="card-body">
                            <img src="images/Cancelor.png" alt="القنصل العام" class="card-img">
                            <p>الحمد لله رب العالمين والصلاة والسلام على اشرف الانبياء والمرسلين سيدنا محمد وعلى آله
                                وصحبه اجمعين وبعد. الابناء والبنات أعضاء الجالية السودانية بمحافظات جنوب مصر...</p>
                            <div class="more-text">
                                <p>الاخوة والاخوات المتعاملين مع القنصلية السلام عليكم ورحمة الله وبركاته. يسرنا في
                                    القنصلية العامة في مطلع العام الجديد وضمن احتفالات بلادنا العزيزة بذكري الاستقلال
                                    وانتصارات قواتنا المسلحة والقوات المساندة لها بتحريرها للعديد من المدن والبلدات
                                    والارياف من دنس التمرد والعمالة يسرنا افتتاح هذه النافذة الهامة التي تطل عليكم منها
                                    القنصلية بخدماتها المختلفة وتوافيكم عبرها باخبارها واخبار السودان ويسعدنا ان نسمع
                                    اراءكم وملاحظاتكم ومقترحاتكم من اجل الارتقاء بالخدمة وتجويدها وتطوير هذه الصفحة
                                    لتواكب طموحاتكم وتوقعاتكم علي الدوام.</p>
                                <p>ودمتم في رعاية الله وحفظه</p>
                                <p><strong>السفير عبد القادر عبد الله محمد</strong><br>القنصل العام بأسوان<br>12/1/2024
                                </p>
                            </div>
                            <a class="read-more" onclick="toggleReadMore(this)">اقرأ المزيد <i
                                    class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-header">
                            <h3>منظمة الصحة العالمية في ضيافة القنصلية</h3>
                            <span>الأنشطة المجتمعية</span>
                        </div>
                        <div class="card-body">
                            <img src="images/WHO.JPG" alt="الدورات التدريبية" class="card-img">
                            <p>استضافت قاعة القنصلية السودانية بمحافظات جنوب مصر لقاءاً بين وفد من منظمة الصحة العالمية
                                مع قيادة مبادرة الاشقاء المصرية السودانية لدعم واسناد الاسر السودانية.</p>
                            <div class="more-text">
                                <p>وقدم الوفد تنويراً عن الخدمات التي تقدمها منظمة الصحة بالتعاون مع مستشفيات اسوان فيما
                                    يتعلق بعلاج امراض الكلى والمساهمة في علاج بعض الامراض الأخرى واجراء العمليات
                                    الجراحية.</p>
                                <p>وتحدث خلال اللقاء السيد اللواء عادل محجوب رئيس المبادرة وتقدم بالشكر لاعضاء وفد منظمة
                                    الصحة ووعد بوضع جميع أعضاء المبادرة في خدمة تسهيل وصول الخدمات لمستحقيها وتقديم
                                    الدعم والاسناد اللازم لهم.</p>
                            </div>
                            <a class="read-more" onclick="toggleReadMore(this)">اقرأ المزيد <i
                                    class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-header">
                            <h3>الدورات التدريبية للجالية بأسوان</h3>
                            <span>الأنشطة المجتمعية</span>
                        </div>
                        <div class="card-body">
                            <img src="images/cer2.JPG" alt="الدورات التدريبية" class="card-img">
                            <p>في اطار سعيها لشحذ الهمم وتطوير الأداء للارتقاء بالمهارات الفردية والجماعية لدى أعضاء
                                الجالية قامت القنصلية السودانية بمحافظات جنوب مصر بأسوان بالاعداد والاشراف على العديد من
                                الدورات التدريبة...</p>
                            <div class="more-text">
                                <p>للجالية شملت - على سبيل المثال لا الحصر - دورة اعداد وتأهيل المعلمين وكذلك دورة العمل
                                    العمل الحر وريادة الاعمال بالإضافة الى دورة التحول الرقمى وذلك من باب المسئولية
                                    المجتمعية للقنصلية تجاههم ومساعدتهم لدخول سوق العمل.</p>
                                <p>وخلال كلمة القاها سعادة القنصل العام عبد القادر عبد الله هنأ الدارسين على اجتهادهم
                                    ونيلهم هذه الشهادات وحثهم على بذل المزيد من الجهد والعمل لرفعة اسم السودان من خلال
                                    التفاني في أداء الاعمل متمنياً لهم التفوق والنجاح في حياتهم العملية. وقدم شكره لكل
                                    الذين ساهمو في إنجاح هذه الدورات. ووعد بتقديم المزيد من الدورات في المرحلة المقبلة.
                                </p>
                                <p><strong>والله ولى التوفيق</strong></p>
                            </div>
                            <a class="read-more" onclick="toggleReadMore(this)">اقرأ المزيد <i
                                    class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>امتحانات الشهادة السودانية 2023</h3>
                            <span>امتحانات الشهادة</span>
                        </div>
                        <div class="card-body">
                            <img src="images/exams.png" alt="امتحانات الشهادة" class="card-img">
                            <p>أشرفت القنصلية بمحافظات جنوب مصر بأسوان على تنظيم أربعة امتحانات لأول مرة بأسوان وهي
                                امتحان الشهادة الابتدائية لولاية الجزيرة 2023 وامتحانات الشهادة الابتدائية والمتوسطة
                                لولاية نهر النيل 2024...</p>
                            <div class="more-text">
                                <p>بالإضافة لامتحانات الشهادة السودانية المؤجلة من العام 2023 والتي اقيمت في الفترة من
                                    28/12/2024 الى 9/1/2025.</p>
                                <p>ويعتبر افتتاح مركز الامتحانات باسوان خدمة نوعية مميزة قدمتها القنصلية لافراد الجالية
                                    حيث كانوا قبل ذلك يذهبون الى القاهرة لاداء هذه الامتحانات.</p>
                                <p><strong>سعدنا بزيارتكم لموقعنا</strong></p>
                            </div>
                            <a class="read-more" onclick="toggleReadMore(this)">اقرأ المزيد <i
                                    class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>
                </div>

                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h3>معلومات مهمة</h3>
                        <ul class="info-list">
                            <li>
                                <strong>الحدود التابعة للقنصلية:</strong>
                                <p>تقدم القنصلية خدماتها للسودانيين المقيمين في محافظات: أسوان، الأقصر، سوهاج، الوادي
                                    الجديد، البحر الأحمر.</p>
                            </li>
                            <li>
                                <strong>ساعات العمل:</strong>
                                <p>من الأحد إلى الخميس من الساعة 9 صباحاً حتى 4 عصراً، ماعدا العطلات الرسمية لجمهورية
                                    مصر العربية.</p>
                            </li>
                            <li>
                                <strong>الأقسام التابعة للقنصلية:</strong>
                                <p>قسم الجوازات والسجل المدني، القسم القنصلي.</p>
                            </li>
                            <li>
                                <strong>لمزيد من المعلومات:</strong>
                                <p>يرجى مراسلتنا عبر أي من وسائل التواصل التالية: الهاتف، الواتساب، الإيميل، الفيسبوك،
                                    تليغرام، أو منصة X.</p>
                            </li>
                        </ul>
                    </div>

                    <div class="sidebar-widget">
                        <h3>تصميم إلكتروني</h3>
                        <p>د. مبارك محمد أحمد</p>
                        <p>البريد الإلكتروني: MubarkElmubark@gmail.com</p>
                    </div>

                    <div class="sidebar-widget">
                        <h3>تحت إشراف</h3>
                        <p>سعادة القنصل العام بأسوان</p>
                        <p>عبد القادر عبد الله محمد</p>
                        <p>نوفمبر 2024</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-widget">
                    <h4>عن هذه الصفحة</h4>
                    <p>هذه هي الصفحة الرسمية للقنصلية العامة لجمهورية السودان بمحافظات جنوب مصر- أسوان.</p>
                </div>

                <div class="footer-widget">
                    <h4>الموقع</h4>
                    <p>تقع القنصلية العامة لجمهورية السودان بأسوان في حي ناصر غرب استاد أسوان.</p>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2523.483851337931!2d32.88306542657271!3d24.068978778454415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x143663265514b203%3A0x85b755ef611f7fc1!2sConsulate%20General%20of%20the%20Republic%20of%20Sudan.!5e1!3m2!1sar!2seg!4v1738058518196!5m2!1sar!2seg"
                        width="100%" height="150" style="border:0; border-radius: 4px;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <div class="footer-widget">
                    <h4>مواقع ذات صلة</h4>
                    <ul class="footer-links">
                        <li><a href="https://mofasudan.website/" target="_blank">وزارة الخارجية السودانية</a></li>
                        <li><a href="https://sudanembassyeg.gov.sd" target="_blank">سفارة جمهورية السودان بالقاهرة</a>
                        </li>
                        <li><a href="https://www.mfa.gov.eg/ar" target="_blank">الخارجية المصرية</a></li>
                    </ul>
                </div>

                <div class="footer-widget">
                    <h4>تواصل معنا</h4>
                    <p>انضم إلينا على وسائل التواصل الاجتماعي:</p>
                    <div class="social-links">
                        <a href="#" title="واتساب"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="تويتر"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="البريد الإلكتروني"><i class="fas fa-envelope"></i></a>
                    </div>
                    <p>واتساب: 00201126071099</p>
                    <p>البريد الإلكتروني: EmbassyAswan@gmail.com</p>
                </div>
            </div>

            <div class="copyright">
                <p>جميع الحقوق محفوظة &copy; القنصلية العامة لجمهورية السودان بأسوان 2024</p>
            </div>
        </div>
    </footer>

    <script src="index.js"></script>
</body>

</html>