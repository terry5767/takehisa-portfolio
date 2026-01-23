        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const faqItem = button.parentElement;
                faqItem.classList.toggle('active');
                const answer = faqItem.querySelector('.faq-answer');
                if (faqItem.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                } else {
                    answer.style.maxHeight = null;
                }
            });
        });

        // Sticky CTA Visibility
        const stickyCta = document.getElementById('sticky-cta');
        const purchaseSection = document.getElementById('purchase');

        if (stickyCta && purchaseSection) {
            window.addEventListener('scroll', () => {
                const scrollY = window.scrollY;
                const heroHeight = document.querySelector('.hero').offsetHeight;
                const purchaseTop = purchaseSection.offsetTop;
                const windowHeight = window.innerHeight;

                // Show after Hero, Hide before Purchase section fully visible
                if (scrollY > 500 && scrollY < (purchaseTop - windowHeight + 200)) {
                    stickyCta.classList.add('visible');
                } else {
                    stickyCta.classList.remove('visible');
                }
            });
        }

        // Smooth Scroll for Sticky Button (and all anchors)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Exit Intent Logic
        const exitPopup = document.getElementById('exit-popup');
        const closePopupBtn = document.getElementById('close-popup');
        let popupShown = false;

        // Check Local Storage
        if (sessionStorage.getItem('luxeSleepPopupShown')) {
            popupShown = true;
        }

        const showPopup = () => {
            if (exitPopup && !popupShown) {
                exitPopup.classList.add('visible');
                popupShown = true;
                sessionStorage.setItem('luxeSleepPopupShown', 'true');
            }
        };

        // Desktop: Mouse Leave
        document.addEventListener('mouseleave', (e) => {
            if (e.clientY < 0) {
                showPopup();
            }
        });

        // Mobile: Timer (15s)
        setTimeout(() => {
            showPopup();
        }, 15000);

        if (closePopupBtn) {
            closePopupBtn.addEventListener('click', () => {
                exitPopup.classList.remove('visible');
            });
        }

        // Close on clicking outside
        if (exitPopup) {
            exitPopup.addEventListener('click', (e) => {
                if (e.target === exitPopup) {
                    exitPopup.classList.remove('visible');
                }
            });
        }

        // Coupon Button Click
        const couponBtn = document.getElementById('use-coupon');
        if (couponBtn) {
            couponBtn.addEventListener('click', () => {
                if (exitPopup) {
                     exitPopup.classList.remove('visible');
                }
            });
        }
