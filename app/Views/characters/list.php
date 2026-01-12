<?= $this->include('templates/header') ?>

<!-- Page Header -->
<section class="section-spacing">
    <div class="relative z-10">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-display text-gradient-premium font-elegant mb-4 animate-in">
                Character Archives
            </h1>
            <p class="text-subheading text-gray-300 max-w-2xl mx-auto animate-in animate-delay-1">
                Browse all characters enrolled in Night Raven College
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="card-premium p-6 text-center hover-lift-premium group">
                <div class="text-4xl font-bold text-gradient-premium mb-2"><?= $total_characters ?></div>
                <p class="text-gray-400 text-sm uppercase tracking-wider">Total Characters</p>
            </div>
            <div class="card-premium p-6 text-center hover-lift-premium group">
                <div class="text-4xl font-bold text-white mb-2"><?= $students_count ?></div>
                <p class="text-gray-400 text-sm uppercase tracking-wider">Students</p>
            </div>
            <div class="card-premium p-6 text-center hover-lift-premium group">
                <div class="text-4xl font-bold text-white mb-2"><?= $staff_count ?></div>
                <p class="text-gray-400 text-sm uppercase tracking-wider">Staff</p>
            </div>
            <div class="card-premium p-6 text-center hover-lift-premium group">
                <div class="text-4xl font-bold text-white mb-2"><?= $housewardens_count ?></div>
                <p class="text-gray-400 text-sm uppercase tracking-wider">Housewardens</p>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="card-premium p-8 mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <form action="<?= base_url('/characters') ?>" method="get" class="relative">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="<?= esc($search ?? '') ?>"
                                   placeholder="Search by name, dormitory, or magic type..."
                                   class="input-premium w-full pl-12 pr-10">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <?php if (!empty($search)): ?>
                            <a href="<?= base_url('/characters') ?>" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white">
                                <i class="fas fa-times"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Role Filter -->
                <div>
                    <select onchange="window.location.href=this.value" class="input-premium w-full">
                        <option value="<?= base_url('/characters') ?>">All Roles</option>
                        <option value="<?= base_url('/characters?filter=student') ?>" <?= $filter == 'student' ? 'selected' : '' ?>>Students</option>
                        <option value="<?= base_url('/characters?filter=housewarden') ?>" <?= $filter == 'housewarden' ? 'selected' : '' ?>>Housewardens</option>
                        <option value="<?= base_url('/characters?filter=staff') ?>" <?= $filter == 'staff' ? 'selected' : '' ?>>Staff</option>
                    </select>
                </div>

                <!-- Dormitory Filter -->
                <div>
                    <select onchange="window.location.href=this.value" class="input-premium w-full">
                        <option value="<?= base_url('/characters') ?>">All Dormitories</option>
                        <?php foreach ($all_dormitories ?? [] as $dorm): ?>
                            <option value="<?= base_url('/characters?filter=' . urlencode($dorm)) ?>" <?= $filter == $dorm ? 'selected' : '' ?>>
                                <?= $dorm ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Active Filters -->
            <?php if (!empty($search) || !empty($filter)): ?>
            <div class="mt-6 pt-6 border-t border-white/10">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-gray-400">Active filters:</span>
                    <?php if (!empty($search)): ?>
                    <span class="badge-premium bg-gradient-to-r from-blue-500 to-cyan-500">
                        <i class="fas fa-search mr-2 text-xs"></i>
                        "<?= esc($search) ?>"
                        <a href="<?= base_url('/characters') ?>" class="ml-2 hover:text-blue-200">
                            <i class="fas fa-times text-xs"></i>
                        </a>
                    </span>
                    <?php endif; ?>
                    
                    <?php if (!empty($filter)): ?>
                    <span class="badge-premium bg-gradient-to-r from-purple-500 to-pink-500">
                        <i class="fas fa-filter mr-2 text-xs"></i>
                        <?= ucfirst($filter) ?>
                        <a href="<?= base_url('/characters') ?>" class="ml-2 hover:text-purple-200">
                            <i class="fas fa-times text-xs"></i>
                        </a>
                    </span>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('/characters') ?>" class="text-sm text-gray-400 hover:text-white ml-2">
                        <i class="fas fa-times-circle mr-1"></i>
                        Clear all
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Flash Messages -->
        <?php if (session()->has('success')): ?>
        <div class="card-premium p-6 mb-8 border-l-4 border-green-500 animate-in">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-white mb-1">Success</p>
                    <p class="text-gray-300"><?= session('success') ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
        <div class="card-premium p-6 mb-8 border-l-4 border-red-500 animate-in">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-white mb-1">Error</p>
                    <p class="text-gray-300"><?= session('error') ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Add Character Button -->
        <div class="flex justify-center mb-12">
            <a href="<?= base_url('/characters/create') ?>" class="btn-premium btn-primary group">
                <i class="fas fa-plus mr-2 group-hover:rotate-180 transition-transform duration-300"></i>
                Add New Character
            </a>
        </div>
    </div>
</section>

<!-- Characters Grid -->
<section class="section-spacing bg-gradient-to-b from-transparent to-nrc-dark/30">
    <div class="relative z-10">
        <?php if (empty($characters)): ?>
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gradient-premium rounded-full p-4 mx-auto mb-6">
                <div class="w-full h-full bg-nrc-dark rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-4xl text-gradient-premium"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-4">No Characters Found</h3>
            <p class="text-gray-400 mb-8 max-w-md mx-auto">
                <?php if (!empty($search) || !empty($filter)): ?>
                    No characters match your search criteria. Try different filters.
                <?php else: ?>
                    The character database is empty. Start by adding your first character!
                <?php endif; ?>
            </p>
            <a href="<?= base_url('/characters/create') ?>" class="btn-premium btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Add Character
            </a>
        </div>
        <?php else: ?>
        <!-- Characters Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($characters as $char): ?>
            <div class="card-premium overflow-hidden hover-lift-premium group">
                <!-- Image -->
                <div class="relative h-56 overflow-hidden">
                    <?php if (!empty($char['image_url'])): ?>
                        <img src="<?= esc($char['image_url']) ?>" 
                             alt="<?= esc($char['name']) ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                            <i class="fas fa-user text-gray-600 text-5xl"></i>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-nrc-dark via-transparent to-transparent"></div>
                    
                    <!-- Role Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="badge-premium bg-gradient-to-r 
                            <?= $char['role'] == 'student' ? 'from-blue-500 to-cyan-500' : 
                               ($char['role'] == 'housewarden' ? 'from-purple-500 to-pink-500' : 
                               ($char['role'] == 'staff' ? 'from-green-500 to-emerald-500' : 'from-yellow-500 to-orange-500')) ?>">
                            <?= ucfirst($char['role']) ?>
                        </span>
                    </div>
                    
                    <!-- Dormitory Badge -->
                    <?php if (!empty($char['dormitory'])): ?>
                    <div class="absolute top-4 right-4">
                        <span class="badge-premium">
                            <?= esc($char['dormitory']) ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-white mb-2 truncate group-hover:text-gradient-premium transition-colors">
                        <?= esc($char['name']) ?>
                    </h3>
                    
                    <?php if (!empty($char['japanese_name'])): ?>
                        <p class="text-gray-400 text-sm mb-3"><?= esc($char['japanese_name']) ?></p>
                    <?php endif; ?>

                    <!-- Info -->
                    <div class="space-y-3 mb-6">
                        <?php if (!empty($char['school_year'])): ?>
                            <div class="flex items-center">
                                <i class="fas fa-graduation-cap text-gray-400 text-sm mr-3 w-5"></i>
                                <span class="text-gray-300 text-sm">Year <?= esc($char['school_year']) ?></span>
                            </div>
                        <?php endif; ?>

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

                    <!-- Actions -->
<div class="grid grid-cols-3 gap-2">
    <a href="<?= base_url('/characters/detail/' . $char['id']) ?>" 
       class="btn-premium btn-primary text-center py-2.5 text-sm">
        <i class="fas fa-eye mr-1"></i>
        View
    </a>
    <a href="<?= base_url('/characters/edit/' . $char['id']) ?>" 
       class="btn-premium btn-secondary text-center py-2.5 text-sm">
        <i class="fas fa-edit mr-1"></i>
        Edit
    </a>
    <a href="<?= base_url('/characters/delete/' . $char['id']) ?>" 
       class="btn-premium text-center py-2.5 text-sm relative overflow-hidden border border-red-500/30 text-red-300 hover:text-red-200 transition-all duration-300"
       style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(244, 114, 182, 0.1) 100%);"
       onmouseover="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(244, 114, 182, 0.2) 100%)'"
       onmouseout="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(244, 114, 182, 0.1) 100%)'"
       onclick="return confirmListDelete('<?= addslashes($char['name']) ?>')">
        <i class="fas fa-trash mr-1"></i>
        Delete
    </a>
</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Results Count -->
        <div class="mt-12 text-center">
            <div class="inline-block card-premium px-6 py-4">
                <p class="text-gray-400">
                    Showing <span class="text-white font-bold"><?= count($characters) ?></span> 
                    of <span class="text-white font-bold"><?= $total_characters ?></span> characters
                    <?php if (!empty($search)): ?>
                        for "<span class="text-gradient-premium font-bold"><?= esc($search) ?></span>"
                    <?php endif; ?>
                    <?php if (!empty($filter)): ?>
                        in <span class="text-gradient-premium font-bold"><?= ucfirst($filter) ?></span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Housewardens Section -->
<?php if (!empty($housewardens) && empty($filter) && empty($search)): ?>
<section class="section-spacing">
    <div class="text-center mb-12">
        <h2 class="text-heading text-gradient-premium font-elegant mb-4">
            Housewardens
        </h2>
        <p class="text-subheading text-gray-300 max-w-2xl mx-auto">
            Leaders of the seven dormitories
        </p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($housewardens as $warden): ?>
        <a href="<?= base_url('/characters/detail/' . $warden['id']) ?>" 
           class="card-premium p-6 hover-lift-premium group">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-crown text-white text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-white truncate"><?= esc($warden['name']) ?></h3>
                    <p class="text-gray-400 text-sm">Housewarden</p>
                </div>
            </div>
            <?php if (!empty($warden['dormitory'])): ?>
            <div class="flex items-center text-gray-300 text-sm">
                <i class="fas fa-home mr-2"></i>
                <span><?= esc($warden['dormitory']) ?></span>
            </div>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?= $this->include('templates/footer') ?>