<?= $this->include('templates/header') ?>

<!-- Page Header -->
<div class="section-spacing">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12">
        <div>
            <h1 class="text-display text-gradient-premium font-elegant mb-2 animate-in">
                Edit Character
            </h1>
            <p class="text-subheading text-gray-300 animate-in animate-delay-1">
                Update information for: <span class="text-white font-semibold"><?= esc($character['name']) ?></span>
            </p>
        </div>
        
        <!-- Quick Actions -->
        <div class="flex gap-3 mt-4 lg:mt-0">
            <a href="<?= base_url('/characters/detail/' . $character['id']) ?>" 
               class="btn-premium btn-secondary">
                <i class="fas fa-eye mr-2"></i>
                View
            </a>
            <a href="<?= base_url('/characters') ?>" 
               class="btn-premium btn-secondary">
                <i class="fas fa-list mr-2"></i>
                All Characters
            </a>
        </div>
    </div>
    
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('error')): ?>
    <div class="card-premium p-6 mb-8 border-l-4 border-red-500 animate-in">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
            </div>
            <div>
                <p class="font-bold text-white mb-1">Error</p>
                <p class="text-gray-300"><?= session()->getFlashdata('error') ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('success')): ?>
    <div class="card-premium p-6 mb-8 border-l-4 border-green-500 animate-in">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-check-circle text-green-400 text-xl"></i>
            </div>
            <div>
                <p class="font-bold text-white mb-1">Success</p>
                <p class="text-gray-300"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Form Container -->
    <div class="card-premium p-8 animate-in">
        <form action="<?= base_url('characters/update/' . $character['id']) ?>" method="POST" class="space-y-10" id="editForm">
            <!-- CSRF Token -->
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            
            <!-- Character Preview -->
            <div class="card-premium p-6 mb-8 bg-gradient-to-r from-purple-500/10 to-pink-500/10">
                <div class="flex flex-col lg:flex-row items-center gap-6">
                    <!-- Character Image -->
                    <div class="lg:w-1/4">
                        <?php if (!empty($character['image_url'])): ?>
                            <img src="<?= esc($character['image_url']) ?>" 
                                 alt="<?= esc($character['name']) ?>"
                                 class="w-48 h-48 object-cover rounded-2xl mx-auto border-2 border-white/10">
                        <?php else: ?>
                            <div class="w-48 h-48 bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl flex items-center justify-center mx-auto border-2 border-white/10">
                                <i class="fas fa-user text-gray-600 text-4xl"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Character Info -->
                    <div class="lg:w-3/4">
                        <div class="flex flex-wrap items-center gap-4 mb-4">
                            <h3 class="text-2xl font-bold text-white"><?= esc($character['name']) ?></h3>
                            <span class="badge-premium">
                                <?= ucfirst($character['role']) ?>
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <?php if (!empty($character['dormitory'])): ?>
                            <div>
                                <p class="text-sm text-gray-400">Dormitory</p>
                                <p class="font-bold text-white"><?= esc($character['dormitory']) ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($character['school_year'])): ?>
                            <div>
                                <p class="text-sm text-gray-400">School Year</p>
                                <p class="font-bold text-white">Year <?= esc($character['school_year']) ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($character['magic_type'])): ?>
                            <div>
                                <p class="text-sm text-gray-400">Magic Type</p>
                                <p class="font-bold text-white"><?= esc($character['magic_type']) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 1: Basic Information -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-id-card text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Basic Information</h2>
                        <p class="text-gray-400">Update fundamental character details</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">
                            Character Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               required
                               value="<?= old('name', esc($character['name'])) ?>"
                               class="input-premium w-full">
                    </div>
                    
                    <!-- Japanese Name -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Japanese Name</label>
                        <input type="text" 
                               name="japanese_name" 
                               value="<?= old('japanese_name', esc($character['japanese_name'] ?? '')) ?>"
                               class="input-premium w-full">
                    </div>
                </div>
            </div>
            
            <!-- Section 2: Role & Status -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-user-tag text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Role & Status</h2>
                        <p class="text-gray-400">Update character's position and status</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Role -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">
                            Role <span class="text-red-400">*</span>
                        </label>
                        <select name="role" 
                                required
                                class="input-premium w-full">
                            <option value="">Select Role</option>
                            <option value="student" <?= old('role', $character['role']) == 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="housewarden" <?= old('role', $character['role']) == 'housewarden' ? 'selected' : '' ?>>Housewarden</option>
                            <option value="staff" <?= old('role', $character['role']) == 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="headmage" <?= old('role', $character['role']) == 'headmage' ? 'selected' : '' ?>>Headmage</option>
                        </select>
                    </div>
                    
                    <!-- Status -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Status</label>
                        <select name="status" 
                                class="input-premium w-full">
                            <option value="active" <?= old('status', $character['status'] ?? 'active') == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $character['status'] ?? 'active') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            <option value="graduated" <?= old('status', $character['status'] ?? 'active') == 'graduated' ? 'selected' : '' ?>>Graduated</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Section 3: College Information -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-school text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">College Information</h2>
                        <p class="text-gray-400">Update academic and dormitory details</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Dormitory -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Dormitory</label>
                        <select name="dormitory" 
                                class="input-premium w-full">
                            <option value="">Select Dormitory</option>
                            <option value="Heartslabyul" <?= old('dormitory', $character['dormitory'] ?? '') == 'Heartslabyul' ? 'selected' : '' ?>>Heartslabyul</option>
                            <option value="Savanaclaw" <?= old('dormitory', $character['dormitory'] ?? '') == 'Savanaclaw' ? 'selected' : '' ?>>Savanaclaw</option>
                            <option value="Octavinelle" <?= old('dormitory', $character['dormitory'] ?? '') == 'Octavinelle' ? 'selected' : '' ?>>Octavinelle</option>
                            <option value="Scarabia" <?= old('dormitory', $character['dormitory'] ?? '') == 'Scarabia' ? 'selected' : '' ?>>Scarabia</option>
                            <option value="Pomefiore" <?= old('dormitory', $character['dormitory'] ?? '') == 'Pomefiore' ? 'selected' : '' ?>>Pomefiore</option>
                            <option value="Ignihyde" <?= old('dormitory', $character['dormitory'] ?? '') == 'Ignihyde' ? 'selected' : '' ?>>Ignihyde</option>
                            <option value="Diasomnia" <?= old('dormitory', $character['dormitory'] ?? '') == 'Diasomnia' ? 'selected' : '' ?>>Diasomnia</option>
                            <option value="Ramshackle" <?= old('dormitory', $character['dormitory'] ?? '') == 'Ramshackle' ? 'selected' : '' ?>>Ramshackle</option>
                            <option value="Staff" <?= old('dormitory', $character['dormitory'] ?? '') == 'Staff' ? 'selected' : '' ?>>Staff</option>
                        </select>
                    </div>
                    
                    <!-- School Year -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">School Year</label>
                        <select name="school_year" 
                                class="input-premium w-full">
                            <option value="">Select Year</option>
                            <option value="1" <?= old('school_year', $character['school_year'] ?? '') == '1' ? 'selected' : '' ?>>Year 1</option>
                            <option value="2" <?= old('school_year', $character['school_year'] ?? '') == '2' ? 'selected' : '' ?>>Year 2</option>
                            <option value="3" <?= old('school_year', $character['school_year'] ?? '') == '3' ? 'selected' : '' ?>>Year 3</option>
                        </select>
                    </div>
                </div>
                
                <!-- Birthday & Height -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Birthday Month -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Birthday Month</label>
                        <select name="birthday_month" 
                                class="input-premium w-full">
                            <option value="">Month</option>
                            <?php 
                            $months = [
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                            ];
                            foreach ($months as $num => $name): 
                            ?>
                                <option value="<?= $num ?>" 
                                    <?= old('birthday_month', $character['birthday_month'] ?? '') == $num ? 'selected' : '' ?>>
                                    <?= $name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Birthday Day -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Birthday Day</label>
                        <select name="birthday_day" 
                                class="input-premium w-full">
                            <option value="">Day</option>
                            <?php for ($i = 1; $i <= 31; $i++): ?>
                                <option value="<?= $i ?>" 
                                    <?= old('birthday_day', $character['birthday_day'] ?? '') == $i ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <!-- Height -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Height (cm)</label>
                        <input type="number" 
                               name="height" 
                               min="100" max="250" step="0.1"
                               value="<?= old('height', esc($character['height'] ?? '')) ?>"
                               class="input-premium w-full">
                    </div>
                </div>
            </div>
            
            <!-- Section 4: Magic Information -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-magic text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Magic Information</h2>
                        <p class="text-gray-400">Update magical abilities</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Magic Type -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Magic Type</label>
                        <input type="text" 
                               name="magic_type" 
                               value="<?= old('magic_type', esc($character['magic_type'] ?? '')) ?>"
                               class="input-premium w-full">
                    </div>
                    
                    <!-- Unique Magic -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Unique Magic</label>
                        <input type="text" 
                               name="unique_magic" 
                               value="<?= old('unique_magic', esc($character['unique_magic'] ?? '')) ?>"
                               class="input-premium w-full">
                    </div>
                </div>
            </div>
            
            <!-- Section 5: Description -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-align-left text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Description</h2>
                        <p class="text-gray-400">Update character personality and background</p>
                    </div>
                </div>
                
                <!-- Personality -->
                <div class="space-y-3 mb-8">
                    <label class="block text-white font-medium">Personality</label>
                    <textarea name="personality" 
                              rows="4"
                              class="input-premium w-full"><?= old('personality', esc($character['personality'] ?? '')) ?></textarea>
                </div>
                
                <!-- Background -->
                <div class="space-y-3">
                    <label class="block text-white font-medium">Background Story</label>
                    <textarea name="background" 
                              rows="4"
                              class="input-premium w-full"><?= old('background', esc($character['background'] ?? '')) ?></textarea>
                </div>
            </div>
            
            <!-- Section 6: Image -->
            <div>
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-image text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Character Image</h2>
                        <p class="text-gray-400">Update character visual</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <label class="block text-white font-medium">Image URL</label>
                    <input type="url" 
                           name="image_url" 
                           value="<?= old('image_url', esc($character['image_url'] ?? '')) ?>"
                           class="input-premium w-full">
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="pt-8 border-t border-white/10">
                <div class="flex flex-col lg:flex-row gap-6">
                    <a href="<?= base_url('/characters/detail/' . $character['id']) ?>" 
                       class="btn-premium btn-secondary flex-1 text-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="btn-premium btn-primary flex-1 group">
                        <i class="fas fa-save mr-2 group-hover:rotate-180 transition-transform"></i>
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->include('templates/footer') ?>