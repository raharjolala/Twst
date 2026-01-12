<?= $this->include('templates/header') ?>

<!-- Hero Section -->
<section class="section-spacing relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0 overflow-hidden">
        <div data-parallax="0.3" class="absolute top-20 left-10 w-96 h-96 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
        <div data-parallax="0.5" class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10">
        <!-- Title -->
        <div class="text-center mb-16">
            <h1 class="text-display text-gradient-premium font-elegant mb-6 animate-in">
                About Night Raven College
            </h1>
            <p class="text-subheading text-gray-300 max-w-3xl mx-auto animate-in animate-delay-1">
                Discover the magical academy where students with exceptional talent are gathered by the Dark Mirror
            </p>
        </div>
        
        <!-- Dark Mirror Introduction -->
        <div class="card-premium p-8 mb-12 hover-lift-premium animate-in">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                <div class="lg:w-1/3">
                    <div class="w-48 h-48 bg-gradient-premium rounded-full p-6 mx-auto glow-animation">
                        <div class="w-full h-full bg-nrc-dark/80 rounded-full flex items-center justify-center border border-white/10">
                            <i class="fas fa-eye text-5xl text-gradient-premium float-animation-premium"></i>
                        </div>
                    </div>
                </div>
                <div class="lg:w-2/3">
                    <h2 class="text-heading text-white font-elegant mb-4">The Dark Mirror's Selection</h2>
                    <p class="text-body text-gray-300 mb-6">
                        Night Raven College is a prestigious magical academy located on Sage's Island. 
                        Students are uniquely selected by the Dark Mirror based on the "darkness" in their hearts 
                        and their exceptional magical potential.
                    </p>
                    <div class="inline-flex items-center text-purple-400">
                        <i class="fas fa-quote-left mr-3 text-2xl opacity-50"></i>
                        <span class="text-lg italic">"State thy name. The nature of thy soul will be judged accordingly."</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- College Information -->
<section class="section-spacing">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- College History -->
        <div class="card-premium p-8 hover-lift-premium animate-in">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-landmark text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">College History</h3>
            </div>
            <div class="space-y-4">
                <p class="text-gray-300">
                    Founded over a century ago, Night Raven College has stood as a beacon of magical education, 
                    nurturing some of the most powerful wizards in Twisted Wonderland's history.
                </p>
                <p class="text-gray-300">
                    The college follows a traditional dormitory system, with each of the seven dorms 
                    representing a different Disney villain and their domain, instilling their unique values 
                    and magical traditions.
                </p>
            </div>
            
            <!-- College Motto -->
            <div class="mt-8 pt-6 border-t border-white/10">
                <h4 class="text-lg font-bold text-white mb-3">College Motto</h4>
                <p class="text-2xl text-center text-gradient-premium font-bold italic">
                    "With Pride and Talent, We Soar High"
                </p>
            </div>
        </div>
        
        <!-- Quick Facts -->
        <div class="card-premium p-8 hover-lift-premium animate-in animate-delay-1">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-star text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Quick Facts</h3>
            </div>
            
            <div class="space-y-6">
                <div class="flex items-center group">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-clock text-purple-400"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Established</p>
                        <p class="text-lg font-bold text-white">Over 1000 years ago</p>
                    </div>
                </div>
                
                <div class="flex items-center group">
                    <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-map-marker-alt text-blue-400"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Location</p>
                        <p class="text-lg font-bold text-white">Sage's Island</p>
                    </div>
                </div>
                
                <div class="flex items-center group">
                    <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-tie text-green-400"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Headmage</p>
                        <p class="text-lg font-bold text-white">Dire Crowley</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dormitories Section -->
<section class="section-spacing bg-gradient-to-b from-transparent to-nrc-dark/30">
    <div class="text-center mb-16">
        <h2 class="text-heading text-gradient-premium font-elegant mb-4 animate-in">
            The Seven Dormitories
        </h2>
        <p class="text-subheading text-gray-300 max-w-3xl mx-auto animate-in animate-delay-1">
            Each dormitory has its own unique rules, values, and magical focus based on their respective Disney villains
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($dormitories as $index => $dorm): ?>
        <div class="card-premium overflow-hidden hover-lift-premium group animate-in" 
             style="animation-delay: <?= $index * 0.1 ?>s">
            <!-- Dormitory Color Bar -->
            <div class="h-2" style="background-color: <?= $dorm['color'] ?>"></div>
            
            <div class="p-8">
                <h3 class="text-xl font-bold text-white mb-2 group-hover:text-gradient-premium transition-colors" 
                    style="color: <?= $dorm['color'] ?>">
                    <?= $dorm['name'] ?>
                </h3>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-400">Housewarden</p>
                        <p class="font-bold text-white"><?= $dorm['warden'] ?></p>
                    </div>
                    
                    <?php if (isset($dorm['vice_warden'])): ?>
                    <div>
                        <p class="text-sm text-gray-400">Vice Housewarden</p>
                        <p class="font-medium text-white"><?= $dorm['vice_warden'] ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-xs text-gray-500">
                    Based on <?= $dorm['theme'] ?? 'Disney villain' ?>
                </div>
            </div>
            
            <!-- Hover Effect -->
            <div class="absolute inset-0 rounded-2xl border-2 border-transparent group-hover:border-white/10 transition-all duration-500"></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Statistics Section -->
<section class="section-spacing">
    <div class="card-premium p-8 hover-lift-premium animate-in">
        <div class="text-center mb-12">
            <h2 class="text-heading text-gradient-premium font-elegant mb-4">
                College Statistics
            </h2>
            <p class="text-subheading text-gray-300">
                Current enrollment and staff numbers at Night Raven College
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="text-5xl font-bold text-white mb-3 group-hover:text-gradient-premium transition-colors">
                    <?= $student_count ?>
                </div>
                <p class="text-gray-400 uppercase tracking-wider text-sm">Students</p>
                <div class="mt-4 h-1 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-purple-500 to-pink-500 rounded-full" 
                         style="width: <?= min(100, ($student_count/500)*100) ?>%"></div>
                </div>
            </div>
            
            <div class="text-center group">
                <div class="text-5xl font-bold text-white mb-3 group-hover:text-gradient-premium transition-colors">
                    <?= $staff_count ?>
                </div>
                <p class="text-gray-400 uppercase tracking-wider text-sm">Staff Members</p>
                <div class="mt-4 h-1 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full" 
                         style="width: <?= min(100, ($staff_count/50)*100) ?>%"></div>
                </div>
            </div>
            
            <div class="text-center group">
                <div class="text-5xl font-bold text-white mb-3 group-hover:text-gradient-premium transition-colors">
                    <?= $housewarden_count ?>
                </div>
                <p class="text-gray-400 uppercase tracking-wider text-sm">Housewardens</p>
                <div class="mt-4 h-1 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-pink-500 to-purple-500 rounded-full" 
                         style="width: <?= min(100, ($housewarden_count/7)*100) ?>%"></div>
                </div>
            </div>
            
            <div class="text-center group">
                <div class="text-5xl font-bold text-white mb-3 group-hover:text-gradient-premium transition-colors">
                    <?= $headmage_count ?>
                </div>
                <p class="text-gray-400 uppercase tracking-wider text-sm">Headmages</p>
                <div class="mt-4 h-1 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full" 
                         style="width: <?= min(100, ($headmage_count/1)*100) ?>%"></div>
                </div>
            </div>
        </div>
        
        <!-- Legend -->
        <div class="mt-12 pt-8 border-t border-white/10">
            <div class="flex flex-wrap justify-center gap-6">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-purple-500 rounded-full mr-2"></div>
                    <span class="text-sm text-gray-400">Current Students</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-500 rounded-full mr-2"></div>
                    <span class="text-sm text-gray-400">Teaching Staff</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-pink-500 rounded-full mr-2"></div>
                    <span class="text-sm text-gray-400">House Leadership</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Campus Information -->
<section class="section-spacing bg-gradient-to-b from-transparent to-nrc-dark/30">
    <div class="text-center mb-16">
        <h2 class="text-heading text-gradient-premium font-elegant mb-4">
            Campus Features
        </h2>
        <p class="text-subheading text-gray-300 max-w-3xl mx-auto">
            Explore the magical facilities and unique features of Night Raven College
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Magical Training -->
        <div class="card-premium p-8 hover-lift-premium group animate-in">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform">
                <i class="fas fa-magic text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white text-center mb-4">Magical Training</h3>
            <p class="text-gray-300 text-center">
                State-of-the-art magical training facilities with specialized classrooms 
                for each type of magic, from elemental manipulation to unique magic development.
            </p>
        </div>
        
        <!-- Dormitory Life -->
        <div class="card-premium p-8 hover-lift-premium group animate-in animate-delay-1">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:rotate-12 transition-transform">
                <i class="fas fa-home text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white text-center mb-4">Dormitory Life</h3>
            <p class="text-gray-300 text-center">
                Seven unique dormitories each with their own traditions, rules, and magical focus. 
                Students live and learn in environments tailored to their magical affinities.
            </p>
        </div>
        
        <!-- Dark Mirror Hall -->
        <div class="card-premium p-8 hover-lift-premium group animate-in animate-delay-2">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-purple-500 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:-rotate-12 transition-transform">
                <i class="fas fa-eye text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white text-center mb-4">Dark Mirror Hall</h3>
            <p class="text-gray-300 text-center">
                The sacred hall where new students are judged by the Dark Mirror. 
                This ancient artifact determines which dormitory each student belongs to based on their soul's nature.
            </p>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>