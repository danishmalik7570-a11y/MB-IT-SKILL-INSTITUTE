<?php
require_once 'db_connect.php';

$student = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM enrollments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
}

if (!$student) {
    die("Invalid Verification Link.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Verification - MB IT Skill Institute</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-0 max-w-lg w-full shadow-2xl overflow-hidden border-4 border-black">
        <div class="bg-black p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white/20 via-transparent to-transparent"></div>
            </div>
            <div class="relative z-10">
                <div class="w-20 h-20 bg-white rounded-2xl mx-auto flex items-center justify-center mb-4 shadow-xl rotate-3">
                    <img src="./assets/Untitled design (5).jpg" class="w-16 h-16 rounded-xl" alt="MB Logo">
                </div>
                <h3 class="text-2xl font-black text-white uppercase tracking-tighter">Admission Confirmed</h3>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-1">Official Digital Verification</p>
            </div>
        </div>
        
        <div class="p-10 text-center">
            <div class="mb-8 relative inline-block">
                <div class="absolute -inset-4 bg-green-500/10 rounded-full blur-xl animate-pulse"></div>
                <div class="bg-white p-4 rounded-3xl shadow-2xl border-2 border-gray-100 relative">
                     <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode('MB_VERIFIED_STUDENT_' . $student['id']); ?>" class="w-48 h-48" alt="QR Verified">
                </div>
            </div>

            <div class="space-y-2 mb-10">
                <h4 class="text-3xl font-black text-gray-900 leading-tight"><?php echo htmlspecialchars($student['name']); ?></h4>
                <p class="text-indigo-600 font-extrabold uppercase tracking-widest text-sm"><?php echo htmlspecialchars($student['course']); ?></p>
                <div class="flex items-center justify-center gap-2 mt-4">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                    <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Verified by MB IT SKILL INSTITUTE</span>
                </div>
            </div>

            <div class="grid grid-cols-4 gap-4">
                <a href="https://wa.me/923115408514" target="_blank" class="flex flex-col items-center gap-2 group">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-green-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase">WhatsApp</span>
                </a>
                <a href="https://www.facebook.com/profile.php?id=61586349735028" target="_blank" class="flex flex-col items-center gap-2 group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase">Facebook</span>
                </a>
                <a href="https://www.instagram.com/mbitskillinstitute/" target="_blank" class="flex flex-col items-center gap-2 group">
                    <div class="w-12 h-12 bg-pink-50 text-pink-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-pink-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase">Instagram</span>
                </a>
                <a href="mailto:mbitskilinstitute@gmail.com" class="flex flex-col items-center gap-2 group">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-red-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase">Gmail</span>
                </a>
            </div>
        </div>
        
        <div class="p-6 bg-gray-50 text-center border-t border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">© 2026 MB IT SKILL INSTITUTE. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
