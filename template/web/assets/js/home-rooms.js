// Add this to your main JS file
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for PHP to render the content
    setTimeout(initializeRoomSlider, 100);
});

function initializeRoomSlider() {
    const backgrounds = document.querySelectorAll('.rooms-hero-bg');
    const cards = document.querySelectorAll('.room-info-card');
    const prevButtons = document.querySelectorAll('.prev-btn');
    const nextButtons = document.querySelectorAll('.next-btn');
    const counters = document.querySelectorAll('.room-counter');
    const navigationContainers = document.querySelectorAll('.room-navigation');
    
    console.log('Found backgrounds:', backgrounds.length);
    console.log('Found cards:', cards.length);
    console.log('Found navigation containers:', navigationContainers.length);

    // Check if we have multiple rooms for slider functionality
    if (backgrounds.length <= 1 && cards.length <= 1) {
        console.log('Single room detected - hiding navigation');
        // Single room - hide navigation but keep the first item active
        navigationContainers.forEach(nav => {
            // nav.style.display = 'none';
        });
        
        // Ensure the first background and card are active
        if (backgrounds[0]) backgrounds[0].classList.add('active');
        if (cards[0]) cards[0].classList.add('active');
        
        return; // Exit, no slider needed
    }

    console.log('Multiple rooms detected - showing navigation and initializing slider');
    
    // Make sure navigation is visible for multiple rooms
    navigationContainers.forEach(nav => {
        nav.style.display = 'flex'; // Ensure navigation is visible
    });

    let currentSlide = 0;
    const totalSlides = Math.min(backgrounds.length, cards.length);
    let isAnimating = false;

    // Ensure only the first slide is active initially
    backgrounds.forEach((bg, index) => {
        bg.classList.toggle('active', index === 0);
    });

    cards.forEach((card, index) => {
        card.classList.toggle('active', index === 0);
    });

    // Update counters with actual total
    counters.forEach(counter => {
        counter.textContent = `01/${totalSlides.toString().padStart(2, '0')}`;
    });

    // Function to update slide
    // function updateSlide(newIndex) {
    //     if ( newIndex < 0 || newIndex >= totalSlides) return;
    //     isAnimating = true;

    //     // Remove active class from current slide
    //     backgrounds[currentSlide]?.classList.remove('active');
    //     cards[currentSlide]?.classList.remove('active');

    //     // Update current slide index
    //     currentSlide = newIndex;

    //     // Add active class to new slide
    //     backgrounds[currentSlide]?.classList.add('active');
    //     cards[currentSlide]?.classList.add('active');

    //     // Update counters
    //     counters.forEach(counter => {
    //         counter.textContent = `${(currentSlide + 1).toString().padStart(2, '0')}/${totalSlides.toString().padStart(2, '0')}`;
    //     });

    //     // Reset animation flag after transition
    //     setTimeout(() => {
    //         isAnimating = false;
    //     }, 800);
    // }

    function updateSlide(newIndex) {
    if (isAnimating || newIndex < 0 || newIndex >= totalSlides) return;
    isAnimating = true;

    const oldIndex = currentSlide;

    // Mark old slide as leaving
    backgrounds[oldIndex]?.classList.remove('active');
    backgrounds[oldIndex]?.classList.add('leaving');
    cards[oldIndex]?.classList.remove('active');
    cards[oldIndex]?.classList.add('leaving');

    // Update current index
    currentSlide = newIndex;

    // Add active to the new slide
    backgrounds[currentSlide]?.classList.add('active');
    cards[currentSlide]?.classList.add('active');

    // Clean up leaving state after transition
    setTimeout(() => {
        backgrounds[oldIndex]?.classList.remove('leaving');
        cards[oldIndex]?.classList.remove('leaving');
        isAnimating = false;
    }, 800);
}


    // Next slide function
    function nextSlide() {
        const nextIndex = (currentSlide + 1) % totalSlides;
        updateSlide(nextIndex);
    }

    // Previous slide function
    function prevSlide() {
        const prevIndex = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSlide(prevIndex);
    }

    // Add event listeners to all navigation buttons
    prevButtons.forEach(btn => {
        btn.addEventListener('click', prevSlide);
    });

    nextButtons.forEach(btn => {
        btn.addEventListener('click', nextSlide);
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });

    // Swipe support for touch devices
    let touchStartX = 0;
    let touchEndX = 0;

    const heroSection = document.querySelector('.rooms-hero-section');
    if (heroSection) {
        heroSection.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });

        heroSection.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                nextSlide(); // Swipe left
            } else {
                prevSlide(); // Swipe right
            }
        }
    }
}