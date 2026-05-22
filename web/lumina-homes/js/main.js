document.addEventListener('DOMContentLoaded', () => {
    // Mobile Navigation
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Header Scroll Effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.padding = '10px 5%';
            header.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.padding = '20px 5%';
            header.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.05)';
        }
    });

    // Hero Slideshow
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let slideInterval;

    if (slides.length > 0) {
        let currentSlide = 0;

        const showSlide = (index) => {
            slides.forEach(s => s.classList.remove('active'));
            slides[index].classList.add('active');
        };

        const nextSlide = () => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        };

        const prevSlide = () => {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        };

        const startSlideshow = () => {
            slideInterval = setInterval(nextSlide, 4000);
        };

        if (prevBtn && nextBtn) {
            prevBtn.addEventListener('click', () => {
                clearInterval(slideInterval);
                prevSlide();
                startSlideshow();
            });
            nextBtn.addEventListener('click', () => {
                clearInterval(slideInterval);
                nextSlide();
                startSlideshow();
            });
        }

        startSlideshow();
    }

    // Category Tabs Filter
    const tabs = document.querySelectorAll('.category-tab');
    const properties = document.querySelectorAll('.property-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            
            const category = tab.dataset.category;
            
            properties.forEach(prop => {
                if (category === 'all' || prop.dataset.category === category) {
                    prop.style.display = 'block';
                    // Trigger reflow for animation
                    prop.style.animation = 'fadeIn 0.5s ease forwards';
                } else {
                    prop.style.display = 'none';
                }
            });
        });
    });

    // Modal Interaction
    const modal = document.getElementById('propertyModal');
    const modalClose = document.querySelector('.close-modal');
    
    properties.forEach(prop => {
        prop.addEventListener('click', () => {
            if (modal) {
                // Here we would dynamically load content depending on the property ID
                // For demonstration, we just show the modal
                modal.classList.add('active');
                document.body.style.overflow = 'hidden'; // prevent background scrolling
            }
        });
    });

    if (modalClose && modal) {
        modalClose.addEventListener('click', () => {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        });
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }
});

// Add Keyframes for filtering animation dynamically
const style = document.createElement('style');
style.innerHTML = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);
