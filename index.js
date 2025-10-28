 // JavaScript محسن للقوائم المنسدلة - الإصدار النهائي
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const mainMenu = document.querySelector('.main-menu');
            const dropdowns = document.querySelectorAll('.dropdown');
            
            // تبديل القائمة الرئيسية
            mobileMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                mainMenu.classList.toggle('active');
            });
            
            // التعامل مع القوائم المنسدلة على الجوال
            dropdowns.forEach(dropdown => {
                const dropdownLink = dropdown.querySelector('a:first-child');
                
                dropdownLink.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        // على الجوال: منع الانتقال للرابط الرئيسي فقط (الذي يحتوي على قائمة فرعية)
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // إغلاق جميع القوائم الأخرى
                        dropdowns.forEach(otherDropdown => {
                            if (otherDropdown !== dropdown && !dropdown.contains(otherDropdown)) {
                                otherDropdown.classList.remove('active');
                            }
                        });
                        
                        // فتح/إغلاق القائمة الحالية
                        dropdown.classList.toggle('active');
                    }
                    // على الكمبيوتر: السماح بالسلوك الطبيعي (التمرير فوقها يفتح القائمة)
                });
            });
            
            // السماح بالانتقال للجميع الروابط في القوائم المنسدلة (باستثناء الروابط الرئيسية)
            document.querySelectorAll('.dropdown-menu a, .main-menu > li:not(.dropdown) > a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        // إذا كان الرابط يشير إلى صفحة حقيقية، اسمح بالانتقال
                        const href = this.getAttribute('href');
                        if (href && href !== '#' && !href.startsWith('javascript')) {
                            // إغلاق جميع القوائم والانتقال للصفحة
                            mainMenu.classList.remove('active');
                            dropdowns.forEach(dropdown => {
                                dropdown.classList.remove('active');
                            });
                            // الانتقال للصفحة سيحدث تلقائياً - لا تمنعه
                        } else {
                            // إذا كان الرابط غير حقيقي، امنع الانتقال
                            e.preventDefault();
                        }
                    }
                });
            });
            
            // السماح بالانتقال للروابط الرئيسية غير المنسدلة
            document.querySelectorAll('.main-menu > li:not(.dropdown) > a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        const href = this.getAttribute('href');
                        if (href && href !== '#' && !href.startsWith('javascript')) {
                            // إغلاق القائمة والانتقال للصفحة
                            mainMenu.classList.remove('active');
                            dropdowns.forEach(dropdown => {
                                dropdown.classList.remove('active');
                            });
                            // الانتقال للصفحة سيحدث تلقائياً
                        } else {
                            e.preventDefault();
                        }
                    }
                });
            });
            
            // إغلاق القوائم عند النقر خارجها
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    if (!e.target.closest('.nav-container')) {
                        mainMenu.classList.remove('active');
                        dropdowns.forEach(dropdown => {
                            dropdown.classList.remove('active');
                        });
                    }
                }
            });
            
            // إغلاق القوائم عند تغيير حجم النافذة
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    mainMenu.classList.remove('active');
                    dropdowns.forEach(dropdown => {
                        dropdown.classList.remove('active');
                    });
                }
            });
            
            // Slider Functionality
            const slidesContainer = document.querySelector('.slides-container');
            const slides = document.querySelectorAll('.slide');
            const prevBtn = document.querySelector('.slider-btn.prev');
            const nextBtn = document.querySelector('.slider-btn.next');
            let currentSlide = 0;
            let slideInterval;
            
            function initSlider() {
                slides.forEach(slide => {
                    slide.style.flex = '0 0 100%';
                    slide.style.width = '100%';
                });
                
                showSlide(currentSlide);
                startSlideShow();
            }
            
            function showSlide(index) {
                if (index < 0) {
                    currentSlide = slides.length - 1;
                } else if (index >= slides.length) {
                    currentSlide = 0;
                } else {
                    currentSlide = index;
                }
                
                const translateXValue = -currentSlide * 100;
                slidesContainer.style.transform = `translateX(${translateXValue}%)`;
            }
            
            function startSlideShow() {
                stopSlideShow();
                slideInterval = setInterval(() => {
                    showSlide(currentSlide + 1);
                }, 8000);
            }
            
            function stopSlideShow() {
                clearInterval(slideInterval);
            }
            
            prevBtn.addEventListener('click', () => {
                stopSlideShow();
                showSlide(currentSlide - 1);
                startSlideShow();
            });
            
            nextBtn.addEventListener('click', () => {
                stopSlideShow();
                showSlide(currentSlide + 1);
                startSlideShow();
            });
            
            slidesContainer.addEventListener('mouseenter', stopSlideShow);
            slidesContainer.addEventListener('mouseleave', startSlideShow);
            
            initSlider();
        });
        
        // Read More Functionality
        function toggleReadMore(button) {
            const moreText = button.previousElementSibling;
            if (moreText.style.display === "block") {
                moreText.style.display = "none";
                button.innerHTML = "اقرأ المزيد <i class='fas fa-arrow-left'></i>";
            } else {
                moreText.style.display = "block";
                button.innerHTML = "عرض أقل <i class='fas fa-arrow-left'></i>";
            }
        }