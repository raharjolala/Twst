<?= $this->include('templates/header') ?>

<!-- Success Message -->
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

<!-- Main Content -->
<div class="section-spacing">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-400 mb-8 animate-in">
        <a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a>
        <i class="fas fa-chevron-right mx-3 text-gray-600"></i>
        <a href="<?= base_url('/characters') ?>" class="hover:text-white transition">Characters</a>
        <i class="fas fa-chevron-right mx-3 text-gray-600"></i>
        <span class="text-white font-medium truncate"><?= esc($character['name']) ?></span>
    </nav>
    
    <!-- Character Profile -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Left Column - Character Card -->
        <div class="lg:col-span-1">
            <div class="card-premium p-8 sticky top-8 hover-lift-premium animate-in">
                <!-- Character Image -->
                <div class="mb-8">
                    <?php if (!empty($character['image_url'])): ?>
                        <img src="<?= esc($character['image_url']) ?>" 
                             alt="<?= esc($character['name']) ?>"
                             class="w-full h-64 object-cover rounded-2xl border-2 border-white/10 group-hover:border-purple-500/30 transition-colors">
                    <?php else: ?>
                        <div class="w-full h-64 bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl flex items-center justify-center border-2 border-white/10">
                            <i class="fas fa-user text-gray-600 text-5xl"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Character Name -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-white mb-2"><?= esc($character['name']) ?></h1>
                    <?php if (!empty($character['japanese_name'])): ?>
                        <p class="text-gray-400"><?= esc($character['japanese_name']) ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Role Badge -->
                <div class="flex justify-center mb-8">
                    <?php
                    $roleColors = [
                        'student' => 'from-blue-500 to-cyan-500',
                        'housewarden' => 'from-purple-500 to-pink-500',
                        'staff' => 'from-green-500 to-emerald-500',
                        'headmage' => 'from-yellow-500 to-orange-500'
                    ];
                    ?>
                    <span class="badge-premium bg-gradient-to-r <?= $roleColors[$character['role']] ?? 'from-gray-500 to-gray-700' ?>">
                        <?= ucfirst($character['role']) ?>
                    </span>
                </div>
                
                <!-- Quick Stats -->
                <div class="space-y-6 mb-8">
                    <?php if (!empty($character['dormitory'])): ?>
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-home text-purple-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Dormitory</p>
                            <p class="text-lg font-bold text-white"><?= esc($character['dormitory']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($character['school_year'])): ?>
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-graduation-cap text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">School Year</p>
                            <p class="text-lg font-bold text-white">Year <?= esc($character['school_year']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($character['birthday_display'])): ?>
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-pink-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-birthday-cake text-pink-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Birthday</p>
                            <p class="text-lg font-bold text-white"><?= esc($character['birthday_display']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($character['height'])): ?>
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-gray-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-ruler-vertical text-gray-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Height</p>
                            <p class="text-lg font-bold text-white"><?= esc($character['height']) ?> cm</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col gap-3">
                    <a href="<?= base_url('/characters/edit/' . $character['id']) ?>" 
                       class="btn-premium btn-primary w-full text-center py-3.5 group">
                        <i class="fas fa-edit mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                        Edit Character
                    </a>
                    
                    <a href="<?= base_url('/characters/delete/' . $character['id']) ?>" 
                       class="btn-premium w-full text-center py-3.5 group relative overflow-hidden border border-red-500/30 text-red-300 hover:text-red-200 transition-all duration-300"
                       style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(244, 114, 182, 0.1) 100%);"
                       onmouseover="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(244, 114, 182, 0.2) 100%)'"
                       onmouseout="this.style.background='linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(244, 114, 182, 0.1) 100%)'"
                       onclick="return confirmDelete('<?= addslashes($character['name']) ?>')">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Character
                    </a>
                    
                    <a href="<?= base_url('/characters') ?>" 
                       class="btn-premium btn-secondary w-full text-center py-3.5 group">
                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform duration-300"></i>
                        Back to List
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Character Details -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Personality Section -->
            <div class="card-premium p-8 hover-lift-premium animate-in">
                <div class="flex items-center mb-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-user-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Personality & Description</h2>
                        <p class="text-gray-400">Character traits and behavior patterns</p>
                    </div>
                </div>
                
                <?php if (!empty($character['personality'])): ?>
                    <div class="prose prose-invert max-w-none">
                        <div class="text-gray-300 leading-relaxed whitespace-pre-line">
                            <?= esc($character['personality']) ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-gray-500 italic p-6 bg-white/5 rounded-xl text-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        No personality description available for this character.
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($character['background'])): ?>
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <h3 class="text-xl font-bold text-white mb-4">Background Story</h3>
                        <div class="text-gray-300 leading-relaxed whitespace-pre-line">
                            <?= esc($character['background']) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Magic Information -->
            <div class="card-premium p-8 hover-lift-premium animate-in animate-delay-1">
                <div class="flex items-center mb-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-magic text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Magic Information</h2>
                        <p class="text-gray-400">Magical abilities and specialties</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php if (!empty($character['magic_type'])): ?>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-fire text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Magic Type</p>
                                <p class="text-2xl font-bold text-white"><?= esc($character['magic_type']) ?></p>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm">
                            The primary type of magic this character specializes in.
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($character['unique_magic'])): ?>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-star text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Unique Magic</p>
                                <p class="text-2xl font-bold text-white"><?= esc($character['unique_magic']) ?></p>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Special unique magic ability that sets this character apart.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($character['image_url'])): ?>
                <div class="mt-8 pt-8 border-t border-white/10">
                    <h3 class="text-xl font-bold text-white mb-4">Character Image</h3>
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                        <div class="flex-1">
                            <p class="text-gray-400 text-sm mb-2">Image URL</p>
                            <a href="<?= esc($character['image_url']) ?>" 
                               target="_blank" 
                               class="text-blue-400 hover:text-blue-300 transition break-all flex items-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                <?= substr(esc($character['image_url']), 0, 50) ?>...
                            </a>
                        </div>
                        <a href="<?= esc($character['image_url']) ?>" 
                           target="_blank"
                           class="btn-premium btn-secondary">
                            <i class="fas fa-expand mr-2"></i>
                            View Full Image
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($dormitory_info)): ?>
            <!-- Dormitory Information -->
            <div class="card-premium p-8 hover-lift-premium animate-in animate-delay-2">
                <div class="flex items-center mb-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-chess-rook text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Dormitory Information</h2>
                        <p class="text-gray-400">Details about <?= esc($character['dormitory']) ?> dormitory</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <p class="text-sm text-gray-400">Housewarden</p>
                            <p class="text-2xl font-bold text-white"><?= $dormitory_info['warden'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Theme</p>
                            <p class="text-xl font-bold text-white"><?= $dormitory_info['theme'] ?></p>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-bold text-white mb-4">Core Values</h4>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($dormitory_info['values'] as $value): ?>
                                <span class="px-4 py-2 bg-white/5 text-gray-300 rounded-full text-sm border border-white/10">
                                    <?= $value ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($related)): ?>
            <!-- Related Characters -->
            <div class="card-premium p-8 hover-lift-premium animate-in animate-delay-2">
                <div class="flex items-center mb-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Same Dormitory Members</h2>
                        <p class="text-gray-400">Other characters from <?= esc($character['dormitory']) ?></p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($related as $related_char): ?>
                    <a href="<?= base_url('/characters/detail/' . $related_char['id']) ?>" 
                       class="card-premium p-4 hover-lift-premium group">
                        <div class="flex items-center">
                            <?php if (!empty($related_char['image_url'])): ?>
                            <div class="w-12 h-12 rounded-xl overflow-hidden mr-4 flex-shrink-0">
                                <img src="<?= esc($related_char['image_url']) ?>" 
                                     alt="<?= esc($related_char['name']) ?>"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                            </div>
                            <?php else: ?>
                            <div class="w-12 h-12 bg-gray-700 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <?php endif; ?>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-white truncate group-hover:text-gradient-premium transition-colors">
                                    <?= esc($related_char['name']) ?>
                                </h4>
                                <p class="text-gray-400 text-sm"><?= ucfirst($related_char['role']) ?></p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-500 ml-2 group-hover:text-white group-hover:translate-x-1 transition-all"></i>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Database Information -->
            <div class="card-premium p-8 hover-lift-premium animate-in animate-delay-3">
                <div class="flex items-center mb-8">
                    <div class="w-14 h-14 bg-gradient-to-br from-gray-500 to-gray-700 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-database text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Database Information</h2>
                        <p class="text-gray-400">Technical details and metadata</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-sm text-gray-400">Character ID</p>
                        <p class="text-xl font-bold text-white">#<?= $character['id'] ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-400">Status</p>
                        <p class="text-xl font-bold text-white">
                            <span class="badge-premium bg-gradient-to-r from-green-500 to-emerald-500">
                                <?= ucfirst($character['status'] ?? 'active') ?>
                            </span>
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-400">Created</p>
                        <p class="text-lg font-bold text-white">
                            <?= !empty($character['created_at']) ? date('F j, Y', strtotime($character['created_at'])) : 'Unknown' ?>
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-400">Last Updated</p>
                        <p class="text-lg font-bold text-white">
                            <?= !empty($character['updated_at']) ? date('F j, Y', strtotime($character['updated_at'])) : 'Never' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Script -->
<script>
function confirmDelete(name) {
    return Swal.fire({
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
                    <span class="text-red-300">All character data will be permanently removed from the database.</span>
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
        return result.isConfirmed;
    });
}
</script>

<?= $this->include('templates/footer') ?>