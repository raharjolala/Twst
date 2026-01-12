<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Twisted Wonderland') ?> - Night Raven College</title>
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=MedievalSharp&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://twisted-wonderland.aniplex.co.jp/favicon.ico">
    
    <!-- Inline Styles -->
    <style>
        /* Premium Custom Variables */
        :root {
            --heartslabyul: #D32E8A;
            --savanaclaw: #F5A623;
            --octavinelle: #1E9EB3;
            --scarabia: #00A86B;
            --pomefiore: #9C6ADE;
            --ignihyde: #2D8CFF;
            --diasomnia: #6A4C93;
            --ramshackle: #8C8C8C;
            --staff: #6366F1;
            --gold: #FFD700;
            --silver: #C0C0C0;
            --nrc-primary: #7C3AED;
            --nrc-secondary: #EC4899;
            --nrc-dark: #0F0A1E;
            --nrc-light: #1A1036;
        }
        
        /* Premium Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-10px) rotate(1deg); }
            66% { transform: translateY(-5px) rotate(-1deg); }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 20px rgba(124, 58, 237, 0.6)); }
            50% { filter: drop-shadow(0 0 30px rgba(236, 72, 153, 0.8)); }
        }
        
        @keyframes sparkle {
            0%, 100% { opacity: 0; transform: scale(0.5); }
            50% { opacity: 1; transform: scale(1); }
        }
        
        @keyframes ripple {
            0% { transform: scale(0); opacity: 1; }
            100% { transform: scale(4); opacity: 0; }
        }
        
        @keyframes slideInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Base Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, 
                var(--nrc-dark) 0%, 
                #160F29 25%, 
                #1A1036 50%, 
                #0F0A1E 100%);
            background-size: 400% 400%;
            animation: gradientShift 20s ease infinite;
            min-height: 100vh;
            color: #E5E7EB;
            overflow-x: hidden;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        /* Premium Font Classes */
        .font-elegant {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.05em;
        }
        
        .font-magical {
            font-family: 'MedievalSharp', cursive;
            letter-spacing: 0.1em;
        }
        
        .font-modern {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Premium Effects */
        .text-gradient-premium {
            background: linear-gradient(135deg, 
                #A78BFA 0%, 
                #7C3AED 25%, 
                #EC4899 50%, 
                #8B5CF6 75%, 
                #3B82F6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            background-size: 200% auto;
            animation: shimmer 3s infinite linear;
        }
        
        .bg-gradient-premium {
            background: linear-gradient(135deg, 
                rgba(124, 58, 237, 0.1) 0%, 
                rgba(236, 72, 153, 0.1) 25%, 
                rgba(139, 92, 246, 0.1) 50%, 
                rgba(59, 130, 246, 0.1) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        
        .hover-lift-premium {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift-premium:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(124, 58, 237, 0.25);
        }
        
        .float-animation-premium {
            animation: float 6s ease-in-out infinite;
        }
        
        .glow-animation {
            animation: glow 2s ease-in-out infinite;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(26, 16, 54, 0.5);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #7C3AED, #EC4899);
            border-radius: 10px;
            border: 2px solid rgba(26, 16, 54, 0.5);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #8B5CF6, #F472B6);
        }
        
        /* Selection */
        ::selection {
            background: rgba(124, 58, 237, 0.5);
            color: white;
        }
        
        /* Loading Spinner */
        .loading-spinner-premium {
            width: 80px;
            height: 80px;
            border: 4px solid transparent;
            border-top: 4px solid #7C3AED;
            border-right: 4px solid #EC4899;
            border-bottom: 4px solid #8B5CF6;
            border-left: 4px solid #3B82F6;
            border-radius: 50%;
            animation: spin 1.5s cubic-bezier(0.68, -0.55, 0.27, 1.55) infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Sparkle Effect */
        .sparkle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            pointer-events: none;
            animation: sparkle 1s ease-in-out infinite;
        }
        
        /* Card Styles */
        .card-premium {
            background: linear-gradient(145deg, 
                rgba(26, 16, 54, 0.8) 0%, 
                rgba(15, 10, 30, 0.9) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, 0.2);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        
        .card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.1), 
                transparent);
            transition: 0.5s;
        }
        
        .card-premium:hover::before {
            left: 100%;
        }
        
        /* Badge Styles */
        .badge-premium {
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            background: linear-gradient(135deg, 
                rgba(124, 58, 237, 0.9), 
                rgba(236, 72, 153, 0.9));
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Button Styles */
        .btn-premium {
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.2), 
                transparent);
            transition: 0.5s;
        }
        
        .btn-premium:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #7C3AED, #EC4899);
            color: white;
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #8B5CF6, #F472B6);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(124, 58, 237, 0.5);
        }
        
        /* Form Styles */
        .input-premium {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 14px 20px;
            color: white;
            transition: all 0.3s;
            font-size: 16px;
            width: 100%;
        }
        
        .input-premium:focus {
            outline: none;
            border-color: #7C3AED;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
            background: rgba(255, 255, 255, 0.08);
        }
        
        /* Navigation */
        .nav-item-premium {
            position: relative;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s;
            font-weight: 500;
            letter-spacing: 0.05em;
        }
        
        .nav-item-premium::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #7C3AED, #EC4899);
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        
        .nav-item-premium:hover::after,
        .nav-item-premium.active::after {
            width: 80%;
        }
        
        /* Section Spacing */
        .section-spacing {
            padding: 80px 0;
        }
        
        /* Decorative Elements */
        .decorative-orb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            z-index: -1;
        }
        
        .orb-purple {
            background: radial-gradient(circle, #7C3AED 0%, transparent 70%);
        }
        
        .orb-pink {
            background: radial-gradient(circle, #EC4899 0%, transparent 70%);
        }
        
        .orb-blue {
            background: radial-gradient(circle, #3B82F6 0%, transparent 70%);
        }
        
        /* Grid Layout */
        .grid-premium {
            display: grid;
            gap: 30px;
        }
        
        /* Typography Scale */
        .text-display {
            font-size: 4.5rem;
            line-height: 1.1;
            font-weight: 700;
        }
        
        .text-heading {
            font-size: 3rem;
            line-height: 1.2;
            font-weight: 600;
        }
        
        .text-subheading {
            font-size: 1.5rem;
            line-height: 1.4;
            font-weight: 500;
        }
        
        .text-body {
            font-size: 1.125rem;
            line-height: 1.6;
        }
        
        /* Animation Classes */
        .animate-in {
            animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .animate-delay-1 {
            animation-delay: 0.1s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-3 {
            animation-delay: 0.3s;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .text-display {
                font-size: 3rem;
            }
            
            .text-heading {
                font-size: 2.25rem;
            }
            
            .section-spacing {
                padding: 60px 0;
            }
            
            .btn-premium {
                padding: 12px 20px;
            }
        }
        
        /* Character card improvements */
        .card-premium .h-56 {
            height: 14rem;
        }
        
        /* Delete button specific styling */
        .btn-premium[style*="linear-gradient"] {
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .btn-premium[style*="linear-gradient"]:hover {
            border-color: rgba(239, 68, 68, 0.5);
        }
        
        /* Better grid spacing */
        .gap-6 {
            gap: 1.5rem;
        }
        
        /* Text truncation */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Ensure consistent button heights */
        .btn-premium.py-3\.5 {
            padding-top: 14px;
            padding-bottom: 14px;
        }
        
        /* Better 3-column button layout */
        .grid.grid-cols-3.gap-2 {
            gap: 0.5rem;
        }
        
        /* Make buttons full width in grid */
        .grid.grid-cols-3 > * {
            flex: 1;
            min-width: 0;
        }
        
        /* Better icon spacing in buttons */
        .btn-premium .fas {
            font-size: 12px;
        }
        
        /* Toast notifications */
        .toast-success {
            border-left-color: #10B981;
        }
        
        .toast-error {
            border-left-color: #EF4444;
        }
        
        /* Light mode support */
        .light-mode {
            --nrc-dark: #ffffff;
            --nrc-light: #f3f4f6;
        }
        
        .light-mode body {
            color: #374151;
            background: linear-gradient(135deg, 
                var(--nrc-dark) 0%, 
                #f3f4f6 25%, 
                #e5e7eb 50%, 
                #d1d5db 100%);
        }
        
        .light-mode .card-premium {
            background: linear-gradient(145deg, 
                rgba(255, 255, 255, 0.9) 0%, 
                rgba(249, 250, 251, 0.95) 100%);
            border: 1px solid rgba(124, 58, 237, 0.1);
        }
        
        .light-mode .text-gradient-premium {
            background: linear-gradient(135deg, 
                #7C3AED 0%, 
                #EC4899 50%, 
                #3B82F6 100%);
        }
        
        .light-mode .input-premium {
            background: rgba(0, 0, 0, 0.03);
            color: #374151;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .light-mode .input-premium:focus {
            border-color: #7C3AED;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }
        /* Fix for select dropdown visibility */
.input-premium {
    background-color: rgba(15, 10, 30, 0.9) !important;
    color: #ffffff !important;
    border: 1px solid rgba(124, 58, 237, 0.3) !important;
}

/* Dropdown options styling for all browsers */
.input-premium option {
    background-color: #0F0A1E !important;
    color: #ffffff !important;
    padding: 12px 16px !important;
    font-size: 14px !important;
}

.input-premium option:hover,
.input-premium option:focus,
.input-premium option:checked {
    background: linear-gradient(135deg, #7C3AED, #EC4899) !important;
    color: white !important;
}

/* For Firefox specifically */
@-moz-document url-prefix() {
    .input-premium option {
        background-color: #0F0A1E !important;
        color: white !important;
    }
}

/* Remove default arrow and add custom */
.input-premium {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23a78bfa'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1.5em;
    padding-right: 2.5rem !important;
}

/* For light mode */
.light-mode .input-premium option {
    background-color: #ffffff !important;
    color: #374151 !important;
    border: 1px solid #e5e7eb !important;
}

.light-mode .input-premium option:hover,
.light-mode .input-premium option:focus,
.light-mode .input-premium option:checked {
    background: linear-gradient(135deg, #7C3AED, #EC4899) !important;
    color: white !important;
}
    </style>
    
    <!-- Custom JavaScript -->
    <script>
    // Main initialization
    document.addEventListener('DOMContentLoaded', function() {
        // Create sparkle effects
        createSparkleEffects();
        
        // Initialize parallax effect
        initParallax();
        
        // Add ripple effect to buttons
        addRippleEffect();
        
        // Initialize back to top button
        initBackToTop();
        
        // Initialize loading overlay
        initLoadingOverlay();
        
        // Auto-hide notifications
        autoHideNotifications();
        
        // Initialize scroll animations
        initScrollAnimations();
        
        // Initialize theme toggle
        initThemeToggle();
        
        // Initialize filter dropdowns
        initFilterDropdowns();
        
        // Initialize search functionality
        initSearch();
        
        // Initialize image lazy loading
        initLazyLoading();
        
        // Initialize mobile menu (if exists)
        initMobileMenu();
    });
    
    // Function definitions
    
    function createSparkleEffects() {
        document.querySelectorAll('.btn-premium, .card-premium').forEach(element => {
            element.addEventListener('mouseenter', function(e) {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = (e.offsetX - 3) + 'px';
                sparkle.style.top = (e.offsetY - 3) + 'px';
                this.appendChild(sparkle);
                
                setTimeout(() => sparkle.remove(), 1000);
            });
        });
    }
    
    function initParallax() {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('[data-parallax]');
            
            parallaxElements.forEach(element => {
                const speed = element.dataset.parallax || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }
    
    function addRippleEffect() {
        document.querySelectorAll('.btn-premium').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    pointer-events: none;
                `;
                
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    }
    
    function initBackToTop() {
        const backToTopBtn = document.getElementById('backToTop');
        
        if (backToTopBtn) {
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.remove('opacity-0', 'invisible');
                    backToTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    backToTopBtn.classList.remove('opacity-100', 'visible');
                    backToTopBtn.classList.add('opacity-0', 'invisible');
                }
            });
            
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    }
    
    function initLoadingOverlay() {
        const loadingOverlay = document.getElementById('loading-overlay');
        
        if (loadingOverlay) {
            // Show loading on navigation
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (link && link.href && link.href.startsWith(window.location.origin) && 
                    !link.href.includes('#') && link.target !== '_blank') {
                    loadingOverlay.classList.remove('hidden');
                }
            });
            
            // Hide loading when page is loaded
            window.addEventListener('load', function() {
                setTimeout(() => {
                    if (loadingOverlay) {
                        loadingOverlay.classList.add('hidden');
                    }
                }, 1000);
            });
        }
    }
    
    function autoHideNotifications() {
        setTimeout(() => {
            document.querySelectorAll('.alert, .border-l-4').forEach(alert => {
                if (alert.closest('.card-premium')) {
                    alert.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 500);
                }
            });
        }, 5000);
    }
    
    function initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, { 
            threshold: 0.1,
            rootMargin: '50px'
        });
        
        document.querySelectorAll('[class*="animate-"]').forEach(el => {
            observer.observe(el);
        });
    }
    
    function initThemeToggle() {
        const themeToggle = document.createElement('button');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        themeToggle.className = 'fixed bottom-6 right-6 w-12 h-12 card-premium flex items-center justify-center z-40 hover-lift-premium';
        themeToggle.title = 'Toggle Theme';
        themeToggle.setAttribute('aria-label', 'Toggle dark/light theme');
        
        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('light-mode');
            const icon = themeToggle.querySelector('i');
            if (document.documentElement.classList.contains('light-mode')) {
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'light');
            } else {
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'dark');
            }
        });
        
        // Load saved theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light') {
            document.documentElement.classList.add('light-mode');
            const icon = themeToggle.querySelector('i');
            icon.className = 'fas fa-sun';
        }
        
        document.body.appendChild(themeToggle);
    }
    
    function initFilterDropdowns() {
        const roleFilter = document.getElementById('roleFilter');
        const dormFilter = document.getElementById('dormFilter');
        
        if (roleFilter) {
            roleFilter.addEventListener('change', function() {
                if (this.value) {
                    window.location.href = this.value;
                }
            });
        }
        
        if (dormFilter) {
            dormFilter.addEventListener('change', function() {
                if (this.value) {
                    window.location.href = this.value;
                }
            });
        }
    }
    
    function initSearch() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.form.submit();
                }
            });
        }
    }
    
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        } else {
            images.forEach(img => {
                img.src = img.dataset.src;
            });
        }
    }
    
    function initMobileMenu() {
        const menuToggle = document.getElementById('menuToggle');
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                const navMenu = document.getElementById('navMenu');
                if (navMenu) {
                    navMenu.classList.toggle('hidden');
                    navMenu.classList.toggle('flex');
                }
            });
        }
    }
    
    // Global functions
    
    function confirmDelete(name, callback) {
        Swal.fire({
            title: 'Delete Character?',
            html: `<div class="text-left space-y-4">
                <p class="text-gray-300 mb-4">Are you sure you want to delete <span class="text-white font-bold">"${name}"</span>?</p>
                <div class="bg-red-900/30 border border-red-700 rounded-lg p-4 space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-400 mr-3 mt-0.5"></i>
                        <span class="text-red-300">This action cannot be undone!</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-database text-red-400 mr-3 mt-0.5"></i>
                        <span class="text-red-300">All character data will be permanently removed.</span>
                    </div>
                </div>
            </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: 'var(--nrc-dark)',
            color: '#ffffff',
            customClass: {
                popup: 'card-premium border border-white/10',
                title: 'text-gradient-premium font-elegant',
                confirmButton: 'btn-premium bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600',
                cancelButton: 'btn-premium btn-secondary'
            },
            showClass: {
                popup: 'animate-in'
            },
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed && typeof callback === 'function') {
                callback();
            }
            return result.isConfirmed;
        });
        
        return false;
    }
    
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        const color = type === 'success' ? 'green' : 'red';
        
        toast.className = `fixed top-6 right-6 card-premium p-4 border-l-4 border-${color}-500 z-50 animate-in`;
        toast.innerHTML = `
            <div class="flex items-center">
                <div class="w-10 h-10 bg-${color}-500/20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas ${icon} text-${color}-400"></i>
                </div>
                <div>
                    <p class="font-medium text-white">${type === 'success' ? 'Success!' : 'Error!'}</p>
                    <p class="text-gray-300 text-sm">${message}</p>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied to clipboard!', 'success');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            showToast('Failed to copy text', 'error');
        });
    }
    
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return true;
        
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                isValid = false;
                
                // Add shake animation
                field.style.animation = 'none';
                setTimeout(() => {
                    field.style.animation = 'shake 0.5s';
                }, 10);
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            showToast('Please fill in all required fields', 'error');
            return false;
        }
        
        return true;
    }
    
    // Utility function for form submissions
    function submitForm(formId, callback) {
        const form = document.getElementById(formId);
        if (!form) return;
        
        if (validateForm(formId)) {
            // Show loading
            const loadingOverlay = document.getElementById('loading-overlay');
            if (loadingOverlay) {
                loadingOverlay.classList.remove('hidden');
            }
            
            // Submit form
            if (typeof callback === 'function') {
                callback();
            } else {
                form.submit();
            }
        }
    }
    
    // Character card actions toggle
    function toggleCharacterActions(cardId) {
        const actions = document.getElementById(`actions-${cardId}`);
        if (actions) {
            actions.classList.toggle('hidden');
            
            // Close other action menus
            document.querySelectorAll('[id^="actions-"]').forEach(menu => {
                if (menu.id !== `actions-${cardId}`) {
                    menu.classList.add('hidden');
                }
            });
        }
    }
    
    // Close all action menus
    function closeAllActionMenus() {
        document.querySelectorAll('[id^="actions-"]').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
    
    // Initialize click outside listener for action menus
    document.addEventListener('click', function(e) {
        if (!e.target.closest('[id^="actions-"]') && !e.target.closest('[onclick*="toggleCharacterActions"]')) {
            closeAllActionMenus();
        }
    });
    </script>
</head>
<body class="antialiased">
    <!-- Animated Background Orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-[-1]">
        <div class="decorative-orb orb-purple float-animation-premium" style="top: 10%; left: 10%; animation-delay: 0s;"></div>
        <div class="decorative-orb orb-pink float-animation-premium" style="top: 60%; right: 10%; animation-delay: 1s;"></div>
        <div class="decorative-orb orb-blue float-animation-premium" style="bottom: 10%; left: 50%; animation-delay: 2s;"></div>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-nrc-dark/95 flex items-center justify-center z-50 transition-all duration-500 hidden">
        <div class="text-center space-y-6">
            <div class="loading-spinner-premium mx-auto"></div>
            <div>
                <p class="text-gradient-premium text-heading font-elegant mb-2">Summoning Archives</p>
                <p class="text-gray-400 text-body">The Dark Mirror is reviewing your request...</p>
            </div>
            <div class="flex justify-center space-x-2">
                <div class="w-3 h-3 bg-purple-500 rounded-full animate-pulse"></div>
                <div class="w-3 h-3 bg-pink-500 rounded-full animate-pulse delay-100"></div>
                <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse delay-200"></div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="flex-grow relative">
        <!-- Header/Navigation -->
        <header class="glass-effect sticky top-0 z-40 border-b border-white/10">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row justify-between items-center py-4 space-y-4 lg:space-y-0">
                    <!-- Logo -->
                    <a href="<?= base_url('/') ?>" class="group flex items-center space-x-4">
                        <div class="relative">
                            <div class="w-16 h-16 bg-gradient-premium rounded-2xl p-3 group-hover:scale-110 transition-transform duration-500 glow-animation">
                                <div class="w-full h-full bg-nrc-dark/80 rounded-xl flex items-center justify-center border border-white/10">
                                    <i class="fas fa-hat-wizard text-3xl text-gradient-premium"></i>
                                </div>
                            </div>
                            <div class="absolute -inset-3 border-2 border-purple-500/30 rounded-3xl animate-ping"></div>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white group-hover:text-gradient-premium transition-all duration-500 font-elegant">
                                Night Raven College
                            </h1>
                            <p class="text-gray-400 text-sm">Magical Archives Database</p>
                        </div>
                    </a>
                    
                    <!-- Navigation -->
                    <nav class="flex flex-wrap justify-center gap-2">
                        <a href="<?= base_url('/') ?>" 
                           class="nav-item-premium <?= current_url() == base_url('/') ? 'active text-white bg-white/5' : 'text-gray-300 hover:text-white hover:bg-white/5' ?>">
                            <i class="fas fa-home mr-2"></i>
                            <span>Home</span>
                        </a>
                        
                        <a href="<?= base_url('/characters') ?>" 
                           class="nav-item-premium <?= strpos(current_url(), '/characters') !== false && !strpos(current_url(), '/create') ? 'active text-white bg-white/5' : 'text-gray-300 hover:text-white hover:bg-white/5' ?>">
                            <i class="fas fa-users mr-2"></i>
                            <span>Characters</span>
                        </a>
                        
                        <a href="<?= base_url('/characters/create') ?>" 
                           class="nav-item-premium btn-primary">
                            <i class="fas fa-plus mr-2"></i>
                            <span>Add Character</span>
                        </a>
                        
                        <a href="<?= base_url('/about') ?>" 
                           class="nav-item-premium <?= current_url() == base_url('/about') ? 'active text-white bg-white/5' : 'text-gray-300 hover:text-white hover:bg-white/5' ?>">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span>About</span>
                        </a>
                    </nav>
                </div>
            </div>
        </header>
        
        <!-- Main Content -->
        <main class="container mx-auto px-6 py-8 animate-in">