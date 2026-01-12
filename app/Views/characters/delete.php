<?= $this->include('templates/header') ?>

<!-- Breadcrumb -->
<div class="mb-6">
    <nav class="flex flex-wrap items-center text-sm text-gray-400">
        <a href="<?= base_url('/') ?>" class="hover:text-white transition">Home</a>
        <i class="fas fa-chevron-right mx-2 text-gray-600"></i>
        <a href="<?= base_url('/characters') ?>" class="hover:text-white transition">Characters</a>
        <i class="fas fa-chevron-right mx-2 text-gray-600"></i>
        <a href="<?= base_url('/characters/detail/' . $character['id']) ?>" class="hover:text-white transition"><?= esc($character['name']) ?></a>
        <i class="fas fa-chevron-right mx-2 text-gray-600"></i>
        <span class="text-red-400 font-medium">Delete</span>
    </nav>
</div>

<!-- Warning Alert -->
<div class="max-w-3xl mx-auto">
    <div class="bg-gradient-to-r from-red-900/40 to-red-800/20 border-l-4 border-red-500 rounded-xl p-6 mb-8 shadow-xl">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-white mb-2">Delete Character</h1>
                <p class="text-red-300">
                    You are about to permanently delete <span class="font-bold text-white"><?= esc($character['name']) ?></span> from the database.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Character Information -->
    <div class="bg-gray-800/70 backdrop-blur-sm rounded-2xl p-8 border border-gray-700 shadow-xl mb-8">
        <h2 class="text-xl font-bold text-white mb-6 flex items-center">
            <i class="fas fa-info-circle text-blue-400 mr-3"></i>
            Character Information
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <div class="mb-4">
                    <p class="text-sm text-gray-400">Character Name</p>
                    <p class="text-2xl font-bold text-white"><?= esc($character['name']) ?></p>
                    <?php if (!empty($character['japanese_name'])): ?>
                    <p class="text-gray-400"><?= esc($character['japanese_name']) ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-400">Role</p>
                        <p class="text-lg font-bold text-white"><?= ucfirst($character['role']) ?></p>
                    </div>
                    
                    <?php if (!empty($character['dormitory'])): ?>
                    <div>
                        <p class="text-sm text-gray-400">Dormitory</p>
                        <p class="text-lg font-bold text-white"><?= esc($character['dormitory']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($character['school_year'])): ?>
                    <div>
                        <p class="text-sm text-gray-400">School Year</p>
                        <p class="text-lg font-bold text-white">Year <?= esc($character['school_year']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div>
                <!-- Character Image -->
                <?php if (!empty($character['image_url'])): ?>
                <div class="mb-6">
                    <p class="text-sm text-gray-400 mb-2">Character Image</p>
                    <img src="<?= esc($character['image_url']) ?>" 
                         alt="<?= esc($character['name']) ?>"
                         class="w-full h-48 object-cover rounded-lg border border-gray-600">
                </div>
                <?php endif; ?>
                
                <div class="space-y-3">
                    <?php if (!empty($character['magic_type'])): ?>
                    <div>
                        <p class="text-sm text-gray-400">Magic Type</p>
                        <p class="text-lg font-bold text-white"><?= esc($character['magic_type']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div>
                        <p class="text-sm text-gray-400">Character ID</p>
                        <p class="text-lg font-bold text-white">#<?= $character['id'] ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-400">Created</p>
                        <p class="text-lg font-bold text-white">
                            <?= !empty($character['created_at']) ? date('F j, Y', strtotime($character['created_at'])) : 'Unknown' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Danger Zone -->
        <div class="bg-red-900/20 border border-red-700 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-skull-crossbones text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Danger Zone</h3>
                    <p class="text-red-300 text-sm">This action cannot be undone</p>
                </div>
            </div>
            
            <ul class="space-y-3 mb-6">
                <li class="flex items-start">
                    <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                    <span class="text-gray-300">The character will be permanently removed from the database</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                    <span class="text-gray-300">All associated data will be deleted</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                    <span class="text-gray-300">This action cannot be reversed</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                    <span class="text-gray-300">Make sure you have a backup if needed</span>
                </li>
            </ul>
            
            <!-- Confirmation Form -->
            <form action="<?= base_url('characters/destroy/' . $character['id']) ?>" method="POST" id="deleteForm">
                <div class="mb-6">
                    <label for="confirmation" class="block text-sm font-medium text-gray-300 mb-3">
                        Type <span class="font-bold text-red-400">"DELETE <?= strtoupper($character['name']) ?>"</span> to confirm:
                    </label>
                    <input type="text" 
                           id="confirmation" 
                           class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white form-input"
                           placeholder='Type "DELETE <?= strtoupper($character['name']) ?>" here'
                           oninput="validateDeleteConfirmation(this)">
                    <p class="text-xs text-gray-500 mt-2">This is case-sensitive and must match exactly</p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row justify-between gap-4">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="<?= base_url('/characters/detail/' . $character['id']) ?>" 
                           class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg font-bold transition flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Character
                        </a>
                        <a href="<?= base_url('/characters') ?>" 
                           class="px-6 py-3 bg-gray-600 hover:bg-gray-500 text-white rounded-lg font-bold transition flex items-center justify-center">
                            <i class="fas fa-list mr-2"></i> All Characters
                        </a>
                    </div>
                    
                    <button type="button" 
                            id="deleteButton"
                            class="px-8 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white rounded-lg font-bold transition flex items-center justify-center opacity-50 cursor-not-allowed"
                            disabled
                            onclick="confirmFinalDelete()">
                        <i class="fas fa-trash mr-2"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Warning Message -->
        <div class="mt-8 text-center">
            <p class="text-gray-400 text-sm">
                <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                Please ensure you want to delete this character before proceeding.
            </p>
        </div>
    </div>
</div>

<!-- JavaScript for Delete Confirmation -->
<script>
    const requiredText = "DELETE <?= strtoupper($character['name']) ?>";
    let isConfirmed = false;
    
    function validateDeleteConfirmation(input) {
        const deleteButton = document.getElementById('deleteButton');
        const isMatch = input.value === requiredText;
        
        if (isMatch) {
            deleteButton.classList.remove('opacity-50', 'cursor-not-allowed');
            deleteButton.classList.add('hover:from-red-500', 'hover:to-pink-500', 'cursor-pointer');
            deleteButton.disabled = false;
            isConfirmed = true;
        } else {
            deleteButton.classList.add('opacity-50', 'cursor-not-allowed');
            deleteButton.classList.remove('hover:from-red-500', 'hover:to-pink-500', 'cursor-pointer');
            deleteButton.disabled = true;
            isConfirmed = false;
        }
    }
    
    function confirmFinalDelete() {
        if (!isConfirmed) return;
        
        const confirmation = confirm(`❗ FINAL WARNING ❗\n\nAre you absolutely sure you want to delete "${'<?= addslashes($character['name']) ?>'}"?\n\nThis will:\n• Permanently delete the character\n• Remove all associated data\n• This action CANNOT be undone\n\nClick OK to proceed or Cancel to go back.`);
        
        if (confirmation) {
            // Show loading
            document.getElementById('loading-overlay').classList.remove('hidden');
            
            // Submit the form
            document.getElementById('deleteForm').submit();
        }
    }
    
    // Prevent accidental navigation
    window.addEventListener('beforeunload', function (e) {
        if (isConfirmed) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
</script>

<?= $this->include('templates/footer') ?>