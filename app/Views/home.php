<?= $this->include('templates/header') ?>

<!-- Hero Section -->
<section class="section-spacing relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0 overflow-hidden">
        <div data-parallax="0.3" class="absolute top-20 left-10 w-96 h-96 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
        <div data-parallax="0.5" class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
    </div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Magical Orb -->
        <div class="flex justify-center mb-12">
            <div class="relative">
                <div class="w-48 h-48 bg-gradient-premium rounded-full p-6 glow-animation">
                    <div class="w-full h-full bg-nrc-dark/80 rounded-full flex items-center justify-center border border-white/10">
                        <i class="fas fa-hat-wizard text-6xl text-gradient-premium float-animation-premium"></i>
                    </div>
                </div>
                <!-- Orb Rings -->
                <div class="absolute -inset-8 border-2 border-purple-500/20 rounded-full animate-pulse"></div>
                <div class="absolute -inset-12 border border-pink-500/10 rounded-full"></div>
            </div>
        </div>
        
        <!-- Title -->
        <div class="text-center mb-12 space-y-6">
            <h1 class="text-display text-gradient-premium font-elegant tracking-tight animate-in">
                Night Raven College
            </h1>
            <p class="text-subheading text-gray-300 max-w-3xl mx-auto animate-in animate-delay-1">
                Where exceptional talents are gathered by the <span class="text-gradient-premium font-semibold">Dark Mirror</span>. 
                Explore the most prestigious magical academy in Twisted Wonderland.
            </p>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-col md:flex-row gap-6 justify-center mb-16 animate-in animate-delay-2">
            <a href="<?= base_url('/characters') ?>" 
               class="btn-premium btn-primary group">
                <i class="fas fa-users mr-3 group-hover:scale-125 transition-transform"></i>
                <span>Browse Characters</span>
                <i class="fas fa-arrow-right ml-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all"></i>
            </a>
            
            <a href="<?= base_url('/characters/create') ?>" 
               class="btn-premium btn-secondary group">
                <i class="fas fa-plus mr-3 group-hover:rotate-180 transition-transform"></i>
                <span>Add New Member</span>
            </a>
        </div>
        
        <!-- Stats Cards -->
        
        
        <!-- Dark Mirror Quote -->
        <div class="max-w-2xl mx-auto card-premium p-8 animate-in">
            <div class="flex items-center justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-premium rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-eye text-2xl text-gradient-premium"></i>
                </div>
                <h3 class="text-heading text-white font-elegant">The Dark Mirror's Decree</h3>
            </div>
            <blockquote class="text-center">
                <p class="text-body text-gray-300 italic mb-4">
                    "State thy name. The nature of thy soul will be judged accordingly. 
                    Only those with exceptional talent and potential shall be admitted."
                </p>
                <footer class="text-gray-500">— The Dark Mirror</footer>
            </blockquote>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="section-spacing bg-gradient-to-b from-transparent to-nrc-dark/30">
    <div class="text-center mb-16">
        <h2 class="text-heading text-gradient-premium font-elegant mb-4 animate-in">
            Magical Navigation
        </h2>
        <p class="text-subheading text-gray-300 max-w-2xl mx-auto animate-in animate-delay-1">
            Discover the wonders of Night Raven College through our curated sections
        </p>
    </div>
    
    <div class="grid-premium grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Characters -->
        <a href="<?= base_url('/characters') ?>" class="card-premium p-8 hover-lift-premium group animate-in">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-gradient-premium transition-colors">
                    Character Archives
                </h3>
            </div>
            <p class="text-gray-400 mb-6 text-body">
                Explore detailed profiles of all students, housewardens, and staff members. 
                Discover their magical abilities, backgrounds, and dormitory affiliations.
            </p>
            <div class="flex items-center text-purple-400 group-hover:text-gradient-premium transition-colors">
                <span class="font-medium">View Collection</span>
                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
            </div>
        </a>
        
        <!-- Add New -->
        <a href="<?= base_url('/characters/create') ?>" class="card-premium p-8 hover-lift-premium group animate-in animate-delay-1">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-gradient-premium transition-colors">
                    Enroll New Member
                </h3>
            </div>
            <p class="text-gray-400 mb-6 text-body">
                Register a new student or staff member to the Night Raven College archives. 
                Document their magical talents and personal information.
            </p>
            <div class="flex items-center text-blue-400 group-hover:text-gradient-premium transition-colors">
                <span class="font-medium">Begin Enrollment</span>
                <i class="fas fa-magic ml-3 group-hover:rotate-180 transition-transform"></i>
            </div>
        </a>
        
        <!-- About -->
        <a href="<?= base_url('/about') ?>" class="card-premium p-8 hover-lift-premium group animate-in animate-delay-2">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-purple-500 rounded-xl flex items-center justify-center mr-4 group-hover:-rotate-12 transition-transform">
                    <i class="fas fa-book-open text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-gradient-premium transition-colors">
                    College History
                </h3>
            </div>
            <p class="text-gray-400 mb-6 text-body">
                Uncover the ancient secrets, traditions, and magical heritage of 
                Night Raven College and its seven legendary dormitories.
            </p>
            <div class="flex items-center text-pink-400 group-hover:text-gradient-premium transition-colors">
                <span class="font-medium">Discover History</span>
                <i class="fas fa-gem ml-3 group-hover:animate-spin"></i>
            </div>
        </a>
    </div>
</section>

<!-- Recent Characters -->
<?php if (!empty($recent_characters)): ?>
<section class="section-spacing">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12">
        <div class="mb-6 lg:mb-0">
            <h2 class="text-heading text-gradient-premium font-elegant mb-2">
                Recently Enrolled
            </h2>
            <p class="text-subheading text-gray-300">
                Newest additions to the Night Raven College archives
            </p>
        </div>
        <a href="<?= base_url('/characters') ?>" 
           class="btn-premium btn-secondary group">
            <span>View All Characters</span>
            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
        </a>
    </div>
    
    <div class="grid-premium grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($recent_characters as $char): ?>
        <div class="card-premium hover-lift-premium group animate-in">
            <!-- Character Image -->
            <div class="relative h-64 overflow-hidden rounded-t-2xl">
                <?php if (!empty($char['image_url'])): ?>
                    <img src="<?= esc($char['image_url']) ?>" 
                         alt="<?= esc($char['name']) ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                        <i class="fas fa-user text-gray-600 text-5xl group-hover:text-gradient-premium transition-colors"></i>
                    </div>
                <?php endif; ?>
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-nrc-dark via-transparent to-transparent"></div>
                
                <!-- Role Badge -->
                <div class="absolute top-6 left-6">
                    <span class="badge-premium">
                        <?= ucfirst($char['role']) ?>
                    </span>
                </div>
            </div>
            
            <!-- Character Info -->
            <div class="p-8">
                <h3 class="text-xl font-bold text-white mb-3 group-hover:text-gradient-premium transition-colors truncate">
                    <?= esc($char['name']) ?>
                </h3>
                
                <!-- Details -->
                <div class="space-y-4 mb-6">
                    <?php if (!empty($char['dormitory'])): ?>
                    <div class="flex items-center">
                        <i class="fas fa-home text-gray-400 text-sm mr-3 w-5"></i>
                        <span class="text-gray-300 text-sm"><?= esc($char['dormitory']) ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($char['magic_type'])): ?>
                    <div class="flex items-center">
                        <i class="fas fa-magic text-gray-400 text-sm mr-3 w-5"></i>
                        <span class="text-gray-300 text-sm truncate"><?= esc($char['magic_type']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-3">
                    <a href="<?= base_url('/characters/detail/' . $char['id']) ?>" 
                       class="btn-premium btn-primary text-sm py-3">
                        <i class="fas fa-eye mr-2"></i>
                        View
                    </a>
                    <a href="<?= base_url('/characters/edit/' . $char['id']) ?>" 
                       class="btn-premium btn-secondary text-sm py-3">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Dormitories Section -->
<section class="section-spacing bg-gradient-to-b from-transparent to-nrc-dark/30">
    <div class="text-center mb-16">
        <h2 class="text-heading text-gradient-premium font-elegant mb-4">
            The Seven Dormitories
        </h2>
        <p class="text-subheading text-gray-300 max-w-2xl mx-auto">
            Each representing a different Disney villain's domain with unique magical traditions
        </p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-7 gap-4">
        <?php
        $dormitories = [
            ['name' => 'Heartslabyul', 'color' => '#D32E8A', 'icon' => 'fa-heart'],
            ['name' => 'Savanaclaw', 'color' => '#F5A623', 'icon' => 'fa-paw'],
            ['name' => 'Octavinelle', 'color' => '#1E9EB3', 'icon' => 'fa-anchor'],
            ['name' => 'Scarabia', 'color' => '#00A86B', 'icon' => 'fa-staff-snake'],
            ['name' => 'Pomefiore', 'color' => '#9C6ADE', 'icon' => 'fa-apple-alt'],
            ['name' => 'Ignihyde', 'color' => '#2D8CFF', 'icon' => 'fa-fire'],
            ['name' => 'Diasomnia', 'color' => '#6A4C93', 'icon' => 'fa-crown']
        ];
        ?>
        
        <?php foreach ($dormitories as $index => $dorm): ?>
        <a href="<?= base_url('/characters?filter=' . urlencode($dorm['name'])) ?>" 
           class="card-premium p-6 text-center hover-lift-premium group animate-in" 
           style="animation-delay: <?= $index * 0.1 ?>s">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform"
                 style="background-color: <?= $dorm['color'] ?>">
                <i class="fas <?= $dorm['icon'] ?> text-white text-xl"></i>
            </div>
            <h3 class="font-bold text-white text-sm uppercase tracking-wider">
                <?= $dorm['name'] ?>
            </h3>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->include('templates/footer') ?>