</main>
    </div>
    
    <!-- Footer -->
    <footer class="glass-effect border-t border-white/10 mt-20">
        <div class="container mx-auto px-6 py-16">
            <!-- Footer Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 mb-16">
                <!-- College Info -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-premium rounded-xl flex items-center justify-center">
                            <i class="fas fa-hat-wizard text-xl text-gradient-premium"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white font-elegant">Night Raven College</h3>
                            <p class="text-gray-400 text-sm">Magical Archives</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-body">
                        A prestigious magical academy where exceptional talents are gathered by the Dark Mirror.
                        Explore the archives of the most gifted students in Twisted Wonderland.
                    </p>
                    
                    <!-- College Motto -->
                    <div class="card-premium p-4">
                        <p class="text-center text-purple-300 italic text-sm">
                            "With Pride and Talent, We Soar High"
                        </p>
                        <p class="text-center text-gray-500 text-xs mt-1">— College Motto</p>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6 font-elegant">Navigation</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="<?= base_url('/') ?>" 
                               class="text-gray-400 hover:text-gradient-premium transition-all duration-300 flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('/characters') ?>" 
                               class="text-gray-400 hover:text-gradient-premium transition-all duration-300 flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <span>Character Archives</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('/characters/create') ?>" 
                               class="text-gray-400 hover:text-gradient-premium transition-all duration-300 flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <span>Add New Character</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('/about') ?>" 
                               class="text-gray-400 hover:text-gradient-premium transition-all duration-300 flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <span>About NRC</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Dormitories -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6 font-elegant">Dormitories</h4>
                    <div class="grid grid-cols-4 gap-2">
                        <?php
                        $dormColors = [
                            'Heartslabyul' => '#D32E8A',
                            'Savanaclaw' => '#F5A623',
                            'Octavinelle' => '#1E9EB3',
                            'Scarabia' => '#00A86B',
                            'Pomefiore' => '#9C6ADE',
                            'Ignihyde' => '#2D8CFF',
                            'Diasomnia' => '#6A4C93',
                            'Ramshackle' => '#8C8C8C'
                        ];
                        ?>
                        
                        <?php foreach ($dormColors as $name => $color): ?>
                        <a href="<?= base_url('/characters?filter=' . urlencode($name)) ?>" 
                           class="group relative">
                            <div class="aspect-square rounded-lg transition-all duration-300 group-hover:scale-110"
                                 style="background-color: <?= $color ?>">
                            </div>
                            <div class="absolute inset-0 bg-white/10 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Contact & Social -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6 font-elegant">Connect</h4>
                    <p class="text-gray-400 text-body mb-6">
                        Follow the magical journey and stay updated with the latest from Night Raven College.
                    </p>
                    
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 card-premium flex items-center justify-center hover-lift-premium group">
                            <i class="fab fa-twitter text-gray-400 group-hover:text-gradient-premium transition-colors"></i>
                        </a>
                        <a href="#" class="w-12 h-12 card-premium flex items-center justify-center hover-lift-premium group">
                            <i class="fab fa-discord text-gray-400 group-hover:text-gradient-premium transition-colors"></i>
                        </a>
                        <a href="#" class="w-12 h-12 card-premium flex items-center justify-center hover-lift-premium group">
                            <i class="fab fa-youtube text-gray-400 group-hover:text-gradient-premium transition-colors"></i>
                        </a>
                    </div>
                    
                    <!-- Dark Mirror -->
                    <div class="mt-8 card-premium p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-eye text-purple-400 mr-2"></i>
                            <span class="text-sm text-gray-300">The Dark Mirror</span>
                        </div>
                        <p class="text-gray-400 text-xs italic">
                            "State thy name. The nature of thy soul will be judged accordingly."
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-white/10 pt-8">
                <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
                    <div class="text-center lg:text-left">
                        <p class="text-gray-500 text-sm mb-2">
                            <i class="fas fa-copyright mr-2"></i> Twisted Wonderland © Disney/Aniplex
                        </p>
                        <p class="text-gray-600 text-xs">
                            This is a fan-made database for educational and entertainment purposes.
                        </p>
                    </div>
                    
                    <!-- Back to Top -->
                    <button id="backToTop" 
                            class="btn-premium btn-secondary opacity-0 invisible transition-all duration-300">
                        <i class="fas fa-arrow-up"></i>
                        <span class="ml-2">Back to Top</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Enhanced JavaScript -->
    <script>
        // Back to Top Button
        const backToTopBtn = document.getElementById('backToTop');
        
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
        
        // Loading Overlay
        const loadingOverlay = document.getElementById('loading-overlay');
        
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
                loadingOverlay.classList.add('hidden');
            }, 1000);
        });
        
        // Auto-hide notifications
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // Initialize animations on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, { threshold: 0.1 });
        
        // Observe all animated elements
        document.querySelectorAll('[class*="animate-"]').forEach(el => {
            observer.observe(el);
        });
        
        // Theme toggle (optional)
        const themeToggle = document.createElement('button');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        themeToggle.className = 'fixed bottom-6 right-6 w-12 h-12 card-premium flex items-center justify-center z-40';
        themeToggle.title = 'Toggle Theme';
        
        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const icon = themeToggle.querySelector('i');
            if (document.documentElement.classList.contains('dark')) {
                icon.className = 'fas fa-sun';
            } else {
                icon.className = 'fas fa-moon';
            }
        });
        
        document.body.appendChild(themeToggle);
    </script>
</body>
</html>