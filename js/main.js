/* ==========================================
   INNAYNOVA TECH LIMITED - MAIN.JS
   Multi-Page, Animated, Responsive Website
   ========================================== */

document.addEventListener('DOMContentLoaded', function() {

    // =====================
    // PRELOADER (Fixed for all environments including preview/live viewers)
    // =====================
    const preloader = document.getElementById('preloader');
    const preloaderProgress = document.querySelector('.preloader-progress');
    const preloaderPercent = document.querySelector('.preloader-percent');

    let progress = 0;
    let preloaderInterval;
    let preloaderDone = false;

    function hidePreloader() {
        if (preloaderDone) return;
        preloaderDone = true;
        if (preloaderInterval) clearInterval(preloaderInterval);
        preloaderProgress.style.width = '100%';
        preloaderPercent.textContent = '100%';
        setTimeout(() => {
            preloader.classList.add('hidden');
            setTimeout(() => {
                document.querySelectorAll('[data-reveal]').forEach(el => {
                    if (isInViewport(el)) {
                        el.classList.add('revealed');
                    }
                });
            }, 100);
        }, 400);
    }

    // Simulate progress
    preloaderInterval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress >= 100) {
            progress = 100;
            clearInterval(preloaderInterval);
            // Wait for window.load OR a max timeout of 3 seconds
            if (document.readyState === 'complete') {
                hidePreloader();
            }
        }
        preloaderProgress.style.width = progress + '%';
        preloaderPercent.textContent = Math.floor(progress) + '%';
    }, 80);

    // Fallback: force hide after 3 seconds max (for preview environments)
    setTimeout(() => {
        hidePreloader();
    }, 3000);

    // Also hide on window.load if not already done
    window.addEventListener('load', () => {
        hidePreloader();
    });

    // =====================
    // CUSTOM CURSOR
    // =====================
    const cursorDot = document.getElementById('cursor-dot');
    const cursorOutline = document.getElementById('cursor-outline');

    if (window.matchMedia('(pointer: fine)').matches) {
        let mouseX = 0, mouseY = 0;
        let outlineX = 0, outlineY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursorDot.style.left = mouseX + 'px';
            cursorDot.style.top = mouseY + 'px';
        });

        function animateCursor() {
            outlineX += (mouseX - outlineX) * 0.15;
            outlineY += (mouseY - outlineY) * 0.15;
            cursorOutline.style.left = outlineX + 'px';
            cursorOutline.style.top = outlineY + 'px';
            requestAnimationFrame(animateCursor);
        }
        animateCursor();

        const interactiveElements = document.querySelectorAll('a, button, .sic-card, .service-card, .portfolio-item, .testimonial-card, .tab-btn, .testimonial-btn, .social-link, .team-card, .why-card, .mv-card, .faq-question');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => cursorOutline.classList.add('hover'));
            el.addEventListener('mouseleave', () => cursorOutline.classList.remove('hover'));
        });
    }

    // =====================
    // NAVBAR SCROLL EFFECT
    // =====================
    const navbar = document.getElementById('navbar');
    let lastScrollY = 0;

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        if (scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        lastScrollY = scrollY;
    }, { passive: true });

    // =====================
    // MOBILE MENU
    // =====================
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // =====================
    // SMOOTH SCROLL FOR NAV LINKS (same-page anchors only)
    // =====================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offset = 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });
            }
        });
    });

    // =====================
    // HERO PARTICLES
    // =====================
    const particlesContainer = document.getElementById('particles');
    if (particlesContainer) {
        const particleCount = 30;
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            const size = Math.random() * 4 + 2;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            particle.style.animationDelay = (Math.random() * 10) + 's';
            particle.style.opacity = Math.random() * 0.3 + 0.1;
            particlesContainer.appendChild(particle);
        }
    }

    // CTA Particles
    const ctaParticles = document.getElementById('cta-particles');
    if (ctaParticles) {
        for (let i = 0; i < 15; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            const size = Math.random() * 3 + 2;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDuration = (Math.random() * 8 + 8) + 's';
            particle.style.animationDelay = (Math.random() * 8) + 's';
            particle.style.opacity = Math.random() * 0.2 + 0.1;
            ctaParticles.appendChild(particle);
        }
    }

    // =====================
    // SCROLL REVEAL
    // =====================
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return rect.top < window.innerHeight * 0.85 && rect.bottom > 0;
    }

    const revealElements = document.querySelectorAll('[data-reveal]');

    function handleScrollReveal() {
        revealElements.forEach(el => {
            if (isInViewport(el) && !el.classList.contains('revealed')) {
                el.classList.add('revealed');
            }
        });
    }

    window.addEventListener('scroll', handleScrollReveal, { passive: true });
    handleScrollReveal();

    // Intersection Observer for better performance
    if ('IntersectionObserver' in window) {
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        revealElements.forEach(el => observer.observe(el));
    }

    // =====================
    // ANIMATED COUNTERS
    // =====================
    const counters = document.querySelectorAll('.stat-number[data-count]');
    let countersAnimated = false;

    function animateCounters() {
        if (countersAnimated) return;
        counters.forEach(counter => {
            const rect = counter.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                countersAnimated = true;
                const target = parseInt(counter.getAttribute('data-count'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                updateCounter();
            }
        });
    }

    window.addEventListener('scroll', animateCounters, { passive: true });
    animateCounters();

    // =====================
    // SIC CARD HOVER EFFECT
    // =====================
    document.querySelectorAll('.sic-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--mouse-x', x + '%');
            card.style.setProperty('--mouse-y', y + '%');
        });
    });

    // =====================
    // PORTFOLIO FILTER
    // =====================
    const tabBtns = document.querySelectorAll('.tab-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            portfolioItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.classList.remove('hidden');
                    item.style.opacity = '1';
                    item.style.transform = 'scale(1)';
                    item.style.position = 'relative';
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        item.classList.add('hidden');
                        item.style.position = 'absolute';
                    }, 400);
                }
            });
        });
    });

    // =====================
    // TESTIMONIALS SLIDER
    // =====================
    const track = document.getElementById('testimonials-track');
    const prevBtn = document.getElementById('test-prev');
    const nextBtn = document.getElementById('test-next');
    const dots = document.querySelectorAll('.dot');

    if (track && prevBtn && nextBtn) {
        let currentSlide = 0;
        const totalSlides = dots.length;

        function updateSlider() {
            const isMobile = window.innerWidth <= 992;
            const slideWidth = isMobile ? 100 : 50;
            track.style.transform = 'translateX(-' + (currentSlide * slideWidth) + '%)';
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        prevBtn.addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        });

        nextBtn.addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateSlider();
            });
        });

        let autoSlide = setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }, 5000);

        track.addEventListener('mouseenter', () => clearInterval(autoSlide));
        track.addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            }, 5000);
        });
    }

    // =====================
    // CONTACT FORM
    // =====================
    const contactForm = document.getElementById('contact-form');
    const toast = document.getElementById('toast');
    const toastMessage = toast ? toast.querySelector('.toast-message') : null;
    const toastIcon = toast ? toast.querySelector('.toast-icon i') : null;
    let toastTimer = null;

    function showToast(message, type) {
        if (!toast) return;

        if (toastTimer) {
            clearTimeout(toastTimer);
            toastTimer = null;
        }

        toast.classList.remove('error', 'success', 'hide');
        toast.classList.add(type === 'error' ? 'error' : 'success');

        if (toastMessage) {
            toastMessage.textContent = message;
        }

        if (toastIcon) {
            toastIcon.className = type === 'error' ? 'fas fa-circle-exclamation' : 'fas fa-check-circle';
        }

        toast.classList.add('show');
        toastTimer = setTimeout(() => {
            toast.classList.add('hide');
            setTimeout(() => {
                toast.classList.remove('show', 'hide');
            }, 260);
        }, 3000);
    }

    if (toast) {
        toast.addEventListener('mouseenter', () => {
            if (toastTimer) {
                clearTimeout(toastTimer);
                toastTimer = null;
            }
        });

        toast.addEventListener('mouseleave', () => {
            if (!toast.classList.contains('show')) return;
            if (toastTimer) {
                clearTimeout(toastTimer);
            }
            toastTimer = setTimeout(() => {
                toast.classList.add('hide');
                setTimeout(() => {
                    toast.classList.remove('show', 'hide');
                }, 260);
            }, 1200);
        });
    }

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitButton = contactForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton ? submitButton.innerHTML : '';
            const nameInput = contactForm.querySelector('#name');
            const emailInput = contactForm.querySelector('#email');
            const subjectInput = contactForm.querySelector('#subject');
            const serviceInput = contactForm.querySelector('#service');
            const messageInput = contactForm.querySelector('#message');

            const nameValue = nameInput ? nameInput.value.trim() : '';
            const emailValue = emailInput ? emailInput.value.trim() : '';
            const subjectValue = subjectInput ? subjectInput.value.trim() : '';
            const serviceValue = serviceInput ? serviceInput.value.trim() : '';
            const messageValue = messageInput ? messageInput.value.trim() : '';

            const namePattern = /^[A-Za-z .,\'-]{2,80}$/;
            if (!namePattern.test(nameValue)) {
                showToast('Please enter a valid full name.', 'error');
                if (nameInput) nameInput.focus();
                return;
            }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailValue) || emailValue.length > 120) {
                showToast('Please enter a valid email address.', 'error');
                if (emailInput) emailInput.focus();
                return;
            }

            if (subjectValue.length < 3 || subjectValue.length > 120) {
                showToast('Subject must be between 3 and 120 characters.', 'error');
                if (subjectInput) subjectInput.focus();
                return;
            }

            if (!serviceValue) {
                showToast('Please choose a service.', 'error');
                if (serviceInput) serviceInput.focus();
                return;
            }

            if (messageValue.length < 10 || messageValue.length > 4000) {
                showToast('Message must be between 10 and 4000 characters.', 'error');
                if (messageInput) messageInput.focus();
                return;
            }

            const formData = new FormData(contactForm);

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span>Sending...</span><i class="fas fa-spinner fa-spin"></i>';
            }

            try {
                const response = await fetch(contactForm.getAttribute('action') || 'contact-submit.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (!response.ok || !data.ok) {
                    showToast(data.message || 'Unable to send message right now.', 'error');
                } else {
                    contactForm.reset();
                    showToast(data.message || 'Message sent successfully.', 'success');
                }
            } catch (err) {
                showToast('Network error. Please try again shortly.', 'error');
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalButtonText;
                }
            }
        });
    }

    // =====================
    // BACK TO TOP
    // =====================
    const backToTop = document.getElementById('back-to-top');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 500) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }, { passive: true });

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // =====================
    // PARALLAX SHAPES
    // =====================
    const shapes = document.querySelectorAll('.shape');
    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        shapes.forEach((shape, index) => {
            const speed = (index + 1) * 0.05;
            shape.style.transform = 'translateY(' + (scrollY * speed) + 'px)';
        });
    }, { passive: true });

    // =====================
    // SCROLL HIDE HERO INDICATOR
    // =====================
    const scrollIndicator = document.querySelector('.hero-scroll');
    if (scrollIndicator) {
        window.addEventListener('scroll', () => {
            scrollIndicator.style.opacity = window.scrollY > 100 ? '0' : '1';
        }, { passive: true });
    }

    // =====================
    // NAVBAR HIDE/SHOW
    // =====================
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const currentScroll = window.scrollY;
        if (currentScroll > lastScroll && currentScroll > 200) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        lastScroll = currentScroll;
    }, { passive: true });
    navbar.style.transition = 'transform 0.3s ease, background 0.3s ease, padding 0.3s ease';

    // =====================
    // MAGNETIC BUTTON EFFECT
    // =====================
    document.querySelectorAll('.btn-primary, .btn-white').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            btn.style.transform = 'translate(' + (x * 0.1) + 'px, ' + (y * 0.1) + 'px)';
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = '';
        });
    });

    // =====================
    // FAQ ACCORDION
    // =====================
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            const isActive = faqItem.classList.contains('active');

            // Close all other items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });

            // Toggle current item
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });

    // =====================
    // PAUSE BRANDS MARQUEE ON HOVER
    // =====================
    const brandsTrack = document.getElementById('brands-track');
    const brandsTrackReverse = document.getElementById('brands-track-reverse');

    if (brandsTrack) {
        brandsTrack.addEventListener('mouseenter', () => {
            brandsTrack.style.animationPlayState = 'paused';
        });
        brandsTrack.addEventListener('mouseleave', () => {
            brandsTrack.style.animationPlayState = 'running';
        });
    }

    if (brandsTrackReverse) {
        brandsTrackReverse.addEventListener('mouseenter', () => {
            brandsTrackReverse.style.animationPlayState = 'paused';
        });
        brandsTrackReverse.addEventListener('mouseleave', () => {
            brandsTrackReverse.style.animationPlayState = 'running';
        });
    }

    console.log('%c Innaynova Tech Limited ', 'background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-size: 20px; font-weight: bold; padding: 10px 20px; border-radius: 10px;');
    console.log('%c Business & Domestic Software Development ', 'color: #6366f1; font-size: 14px;');
});
