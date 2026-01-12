<?= $this->include('templates/header') ?>

<!-- Page Header -->
<div class="section-spacing">
    <div class="text-center mb-12">
        <h1 class="text-display text-gradient-premium font-elegant mb-4 animate-in">
            Enroll New Character
        </h1>
        <p class="text-subheading text-gray-300 max-w-2xl mx-auto animate-in animate-delay-1">
            Register a new student or staff member to the Night Raven College archives
        </p>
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
        <form action="<?= base_url('characters/store') ?>" method="POST" class="space-y-10" id="characterForm">
            <!-- CSRF Token -->
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
            
            <!-- Section 1: Basic Information -->
            <div class="border-b border-white/10 pb-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-id-card text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Basic Information</h2>
                        <p class="text-gray-400">Enter the character's fundamental details</p>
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
                               value="<?= old('name', $character['name'] ?? '') ?>"
                               class="input-premium w-full"
                               placeholder="Enter full name">
                    </div>
                    
                    <!-- Japanese Name -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Japanese Name</label>
                        <input type="text" 
                               name="japanese_name" 
                               value="<?= old('japanese_name', $character['japanese_name'] ?? '') ?>"
                               class="input-premium w-full"
                               placeholder="Optional Japanese name">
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
                        <p class="text-gray-400">Define the character's position and current status</p>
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
                            <option value="student" <?= old('role', $character['role'] ?? '') == 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="housewarden" <?= old('role', $character['role'] ?? '') == 'housewarden' ? 'selected' : '' ?>>Housewarden</option>
                            <option value="staff" <?= old('role', $character['role'] ?? '') == 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="headmage" <?= old('role', $character['role'] ?? '') == 'headmage' ? 'selected' : '' ?>>Headmage</option>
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
                        <p class="text-gray-400">Academic and dormitory details</p>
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
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>" <?= old('birthday_month') == $i ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <!-- Birthday Day -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Birthday Day</label>
                        <select name="birthday_day" 
                                class="input-premium w-full">
                            <option value="">Day</option>
                            <?php for ($i = 1; $i <= 31; $i++): ?>
                                <option value="<?= $i ?>" <?= old('birthday_day') == $i ? 'selected' : '' ?>>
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
                               value="<?= old('height', $character['height'] ?? '') ?>"
                               class="input-premium w-full"
                               placeholder="e.g., 175.5">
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
                        <p class="text-gray-400">Magical abilities and specialties</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Magic Type -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Magic Type</label>
                        <input type="text" 
                               name="magic_type" 
                               value="<?= old('magic_type', $character['magic_type'] ?? '') ?>"
                               class="input-premium w-full"
                               placeholder="e.g., Fire, Water, Wind">
                    </div>
                    
                    <!-- Unique Magic -->
                    <div class="space-y-3">
                        <label class="block text-white font-medium">Unique Magic</label>
                        <input type="text" 
                               name="unique_magic" 
                               value="<?= old('unique_magic', $character['unique_magic'] ?? '') ?>"
                               class="input-premium w-full"
                               placeholder="Special unique magic">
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
                        <p class="text-gray-400">Character personality and background</p>
                    </div>
                </div>
                
                <!-- Personality -->
                <div class="space-y-3 mb-8">
                    <label class="block text-white font-medium">Personality</label>
                    <textarea name="personality" 
                              rows="4"
                              class="input-premium w-full"
                              placeholder="Describe the character's personality..."><?= old('personality', $character['personality'] ?? '') ?></textarea>
                </div>
                
                <!-- Background -->
                <div class="space-y-3">
                    <label class="block text-white font-medium">Background Story</label>
                    <textarea name="background" 
                              rows="4"
                              class="input-premium w-full"
                              placeholder="Character's background story..."><?= old('background', $character['background'] ?? '') ?></textarea>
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
                        <p class="text-gray-400">Visual representation of the character</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <label class="block text-white font-medium">Image URL</label>
                    <input type="url" 
                           name="image_url" 
                           value="<?= old('image_url', $character['image_url'] ?? '') ?>"
                           class="input-premium w-full"
                           placeholder="https://example.com/character.jpg">
                    <p class="text-gray-500 text-sm mt-2">Full URL to character image (optional)</p>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="pt-8 border-t border-white/10">
                <div class="flex flex-col lg:flex-row gap-6">
                    <a href="<?= base_url('/characters') ?>" 
                       class="btn-premium btn-secondary flex-1 text-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="btn-premium btn-primary flex-1 group">
                        <i class="fas fa-plus-circle mr-2 group-hover:rotate-180 transition-transform"></i>
                        Enroll Character
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Form Validation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('characterForm');
    
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let valid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                valid = false;
                
                // Add error animation
                field.style.animation = 'none';
                setTimeout(() => {
                    field.style.animation = 'shake 0.5s';
                }, 10);
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!valid) {
            e.preventDefault();
            
            // Show error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'card-premium p-6 mb-8 border-l-4 border-red-500 animate-in';
            errorDiv.innerHTML = `
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white mb-1">Missing Information</p>
                        <p class="text-gray-300">Please fill in all required fields marked with *</p>
                    </div>
                </div>
            `;
            
            form.parentNode.insertBefore(errorDiv, form);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                errorDiv.style.opacity = '0';
                errorDiv.style.transform = 'translateY(-20px)';
                setTimeout(() => errorDiv.remove(), 300);
            }, 5000);
        }
    });
    
    // Add shake animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    `;
    document.head.appendChild(style);
});
</script>

<?= $this->include('templates/footer') ?>