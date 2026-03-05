<?php
require_once __DIR__ . '/config/session.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - TodoFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0d0e17; color: #f1f5f9; }
        .glass { background: rgba(255,255,255,0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); }
        .gradient-text { background: linear-gradient(135deg, #818cf8, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .orb { position: fixed; border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: -1; }
        .avatar-preview { transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .color-radio:checked + label { border-color: #6366f1; transform: scale(1.15); box-shadow: 0 0 15px rgba(99,102,241,0.4); }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8 flex items-center justify-center">
    <div class="orb w-[500px] h-[500px] bg-indigo-600/10 -top-40 -right-20"></div>
    <div class="orb w-[400px] h-[400px] bg-purple-600/10 -bottom-20 -left-20"></div>

    <div class="w-full max-w-2xl text-left">
        <!-- Back Button -->
        <a href="index.php" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-8 group">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            <span class="font-medium">Back to Dashboard</span>
        </a>

        <div class="glass rounded-[32px] p-8 md:p-12 shadow-2xl">
            <div class="flex flex-col md:flex-row gap-10 items-center">
                <!-- Avatar Preview -->
                <div class="relative group">
                    <div id="avatarPreview" class="avatar-preview w-32 h-32 md:w-40 md:h-40 rounded-full flex items-center justify-center text-4xl md:text-5xl font-black text-white shadow-2xl" style="background: <?= htmlspecialchars($user['color']) ?>">
                        <?= htmlspecialchars($user['initials']) ?>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center border-4 border-[#0d0e17] text-white">
                        <i class="fas fa-camera text-sm"></i>
                    </div>
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Profile Settings</h1>
                    <p class="text-slate-400">Manage your avatar and personal information</p>
                </div>
            </div>

            <form id="profileForm" onsubmit="updateProfile(event)" class="mt-12 space-y-8">
                <!-- Name -->
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-300 ml-1 uppercase tracking-wider">Display Name</label>
                    <input type="text" id="userName" required value="<?= htmlspecialchars($user['name']) ?>" oninput="updateInitials(this.value)" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all text-lg" placeholder="Enter your name">
                </div>

                <!-- Avatar Color -->
                <div class="space-y-4">
                    <label class="block text-sm font-semibold text-slate-300 ml-1 uppercase tracking-wider">Avatar Color Theme</label>
                    <div class="flex flex-wrap gap-4">
                        <?php
                        $colors = [
                            '#6366f1' => 'Indigo',
                            '#ec4899' => 'Pink',
                            '#10b981' => 'Emerald',
                            '#f59e0b' => 'Amber',
                            '#3b82f6' => 'Blue',
                            '#8b5cf6' => 'Violet',
                            '#f43f5e' => 'Rose',
                            '#06b6d4' => 'Cyan'
                        ];
                        foreach ($colors as $hex => $name):
                        ?>
                        <div class="relative">
                            <input type="radio" name="color" id="col_<?= substr($hex, 1) ?>" value="<?= $hex ?>" class="color-radio hidden" <?= $user['color'] == $hex ? 'checked' : '' ?> onchange="updatePreviewColor('<?= $hex ?>')">
                            <label for="col_<?= substr($hex, 1) ?>" class="block w-10 h-10 rounded-full cursor-pointer border-2 border-transparent transition-all" style="background: <?= $hex ?>" title="<?= $name ?>"></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="submit" id="saveBtn" class="flex-1 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-2xl shadow-lg shadow-indigo-500/25 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                    <a href="index.php" class="flex-1 bg-white/5 hover:bg-white/10 text-slate-300 font-bold py-4 px-8 rounded-2xl text-center transition-all border border-white/5">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-50 hidden">
        <div class="flex items-center gap-3 glass rounded-2xl px-6 py-4 shadow-2xl animate-fade-up">
            <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                <i class="fas fa-check text-emerald-500"></i>
            </div>
            <span class="text-white font-medium">Changes saved successfully!</span>
        </div>
    </div>

    <script>
        function updateInitials(name) {
            const initial = name ? name.charAt(0).toUpperCase() : 'U';
            document.getElementById('avatarPreview').textContent = initial;
        }

        function updatePreviewColor(color) {
            document.getElementById('avatarPreview').style.background = color;
        }

        async function updateProfile(e) {
            e.preventDefault();
            const btn = document.getElementById('saveBtn');
            const originalContent = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

            const name = document.getElementById('userName').value;
            const avatar_color = document.querySelector('input[name="color"]:checked').value;

            try {
                const res = await fetch('api/profile.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, avatar_color })
                });
                
                if (res.ok) {
                    showToast();
                    setTimeout(() => window.location.href = 'index.php', 1500);
                }
            } catch (err) {
                console.error(err);
                alert('Failed to save profile. Please try again.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }
        }

        function showToast() {
            const toast = document.getElementById('toast');
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }
    </script>
</body>
</html>