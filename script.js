document.addEventListener('DOMContentLoaded', () => {
    // Generic Slider Function
    const initSlider = (containerSelector, prevBtnSelector, nextBtnSelector, intervalTime = 5000) => {
        const container = document.querySelector(containerSelector);
        if (!container) return;

        const slides = container.querySelectorAll('.slide');
        const prevBtn = container.querySelector(prevBtnSelector);
        const nextBtn = container.querySelector(nextBtnSelector);

        if (!slides.length) return;

        const totalSlides = slides.length;
        let currentSlide = 0;
        let slideInterval;

        const setSlide = (index) => {
            if (index < 0) {
                currentSlide = totalSlides - 1;
            } else if (index >= totalSlides) {
                currentSlide = 0;
            } else {
                currentSlide = index;
            }

            slides.forEach((slide, i) => {
                if (i === currentSlide) {
                    slide.classList.add('active');
                    slide.style.opacity = '1';
                } else {
                    slide.classList.remove('active');
                    slide.style.opacity = '0';
                }
            });
        };

        // Initialize first slide opacity
        slides.forEach((slide, i) => {
            if (i === 0) {
                slide.style.opacity = '1';
            } else {
                slide.style.opacity = '0';
            }
        });

        const nextSlide = () => {
            setSlide(currentSlide + 1);
        };

        const prevSlide = () => {
            setSlide(currentSlide - 1);
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                prevSlide();
                resetInterval();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                nextSlide();
                resetInterval();
            });
        }

        const startInterval = () => {
            if (intervalTime > 0) {
                slideInterval = setInterval(nextSlide, intervalTime);
            }
        };

        const resetInterval = () => {
            clearInterval(slideInterval);
            startInterval();
        };

        startInterval();
    };

    // Initialize Hero Slider
    initSlider('.hero-slider', '.prev-btn', '.next-btn', 5000);

    // EmailJS is initialized in index.html

    // Form submission handler
    const form = document.getElementById('contactForm');
    if (form) {
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const formStatus = document.getElementById('formStatus');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Check honeypot field for spam
            if (document.getElementById('honeypot') && document.getElementById('honeypot').value) {
                form.reset();
                return;
            }

            // Show loading modal
            showStatusModal('loading');

            try {
                // Get form data
                const formData = new FormData(form);

                // Send data to PHP script
                const response = await fetch('submit_enrollment.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showStatusModal('success');
                    form.reset();
                } else {
                    throw new Error(result.message || 'Error sending message');
                }
            } catch (error) {
                showStatusModal('error', error.message);
                console.error('Submission Error:', error);
            }
        });
    }

    // Modal Helper functions
    window.showStatusModal = (state, message = '') => {
        const modal = document.getElementById('statusModal');
        const states = ['modalLoading', 'modalSuccess', 'modalError'];

        states.forEach(s => document.getElementById(s).classList.add('hidden'));

        if (state === 'loading') {
            document.getElementById('modalLoading').classList.remove('hidden');
        } else if (state === 'success') {
            document.getElementById('modalSuccess').classList.remove('hidden');
        } else if (state === 'error') {
            document.getElementById('modalError').classList.remove('hidden');
            document.getElementById('errorText').textContent = message;
        }

        modal.classList.add('active');
    };

    window.closeStatusModal = () => {
        document.getElementById('statusModal').classList.remove('active');
    };

    // Scrollspy for Active Navigation Links
    const sections = document.querySelectorAll('section, footer');
    const navLinks = document.querySelectorAll('.nav-menu-desktop a, .mobile-nav-links a');

    const updateActiveLink = () => {
        let current = '';
        const scrollPosition = window.scrollY + 100; // Offset for fixed header

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        // Specific check for bottom of page to highlight Contact
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 50) {
            current = 'contact';
        }

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(`#${current}`)) {
                link.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', updateActiveLink);
    window.addEventListener('load', updateActiveLink);


    // Smooth scrolling for footer links
    document.querySelectorAll('footer a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Initialize Vision & Mission animations
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
            }
        });
    }, observerOptions);

    // Observe Vision & Mission elements
    document.querySelectorAll('.vision-mission-section').forEach(element => {
        observer.observe(element);
    });

    // Mobile Menu Logic
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mobileNavOverlay = document.querySelector('.mobile-nav-overlay');
    const mobileCloseBtn = document.querySelector('.mobile-close-btn');

    // Toggle mobile menu
    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            mobileNavOverlay.classList.toggle('active');
        });
    }

    // Close mobile menu
    if (mobileCloseBtn) {
        mobileCloseBtn.addEventListener('click', () => {
            mobileNavOverlay.classList.remove('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        if (mobileNavOverlay && mobileToggle &&
            !mobileNavOverlay.contains(e.target) &&
            !mobileToggle.contains(e.target)) {
            mobileNavOverlay.classList.remove('active');
        }
    });

    // FAQ Accordion functionality
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', function () {
            const faqItem = this.closest('.faq-item');
            const answer = faqItem.querySelector('.faq-answer');
            const arrow = this.querySelector('.faq-arrow');

            // Toggle answer visibility
            answer.classList.toggle('hidden');

            // Rotate arrow
            if (answer.classList.contains('hidden')) {
                arrow.style.transform = 'rotate(0deg)';
            } else {
                arrow.style.transform = 'rotate(180deg)';
            }

            // Close other items
            faqQuestions.forEach(otherQuestion => {
                if (otherQuestion !== question) {
                    const otherItem = otherQuestion.closest('.faq-item');
                    const otherAnswer = otherItem.querySelector('.faq-answer');
                    const otherArrow = otherQuestion.querySelector('.faq-arrow');

                    if (!otherAnswer.classList.contains('hidden')) {
                        otherAnswer.classList.add('hidden');
                        otherArrow.style.transform = 'rotate(0deg)';
                    }
                }
            });
        });
    });

    // Enroll button click handler
    const enrollButtons = document.querySelectorAll('.enroll-btn, .btn-enroll-primary, .btn-enroll-mobile');

    enrollButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Scroll to contact section
            const contactSection = document.querySelector('#contact');
            if (contactSection) {
                contactSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Testimonial Carousel Logic
    const initTestimonialSlider = () => {
        const slider = document.querySelector('.testimonials-slider');
        const container = document.querySelector('.testimonials-container');
        const nextBtn = document.getElementById('nextTestimonial');
        const prevBtn = document.getElementById('prevTestimonial');

        if (!slider || !container || !nextBtn || !prevBtn) return;

        let currentTranslate = 0;
        const cards = document.querySelectorAll('.testimonial-card');

        if (cards.length === 0) return;

        const getCardWidth = () => {
            return cards[0].offsetWidth + 24; // Card width + gap (approx 24px/1.5rem)
        };

        const updateSlider = () => {
            slider.style.transform = `translateX(${currentTranslate}px)`;
        };

        const slideNext = () => {
            const cardWidth = getCardWidth();
            const containerWidth = container.offsetWidth;
            const totalWidth = cards.length * cardWidth;

            // Check if we can scroll more
            if (Math.abs(currentTranslate) + containerWidth < totalWidth) {
                currentTranslate -= cardWidth;
            } else {
                // Loop back to start
                currentTranslate = 0;
            }
            updateSlider();
        };

        const slidePrev = () => {
            const cardWidth = getCardWidth();

            if (currentTranslate < 0) {
                currentTranslate += cardWidth;
            } else {
                // Go to end
                // Align the last card to the right edge if possible, or just scroll to end
                // Simplified: loop to effectively the end
                const containerWidth = container.offsetWidth;
                const totalWidth = cards.length * cardWidth;
                // Calculate max translate to show last cards
                // Ensure we don't overshoot positively
                currentTranslate = -(totalWidth - containerWidth);
                if (currentTranslate > 0) currentTranslate = 0;
            }
            updateSlider();
        };

        nextBtn.addEventListener('click', () => {
            slideNext();
            resetTimer();
        });

        prevBtn.addEventListener('click', () => {
            slidePrev();
            resetTimer();
        });

        let autoPlayTimer = setInterval(slideNext, 3000);

        const resetTimer = () => {
            clearInterval(autoPlayTimer);
            autoPlayTimer = setInterval(slideNext, 3000);
        };

        // Pause on hover
        container.addEventListener('mouseenter', () => clearInterval(autoPlayTimer));
        container.addEventListener('mouseleave', () => resetTimer());

        // Handle resize to reset or adjust
        window.addEventListener('resize', () => {
            currentTranslate = 0;
            updateSlider();
        });
    };

    initTestimonialSlider();
});