<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireLogin();

// Fetch enrollments
$result = $conn->query("SELECT * FROM enrollments ORDER BY submitted_at DESC");
$enrollments = $result->fetch_all(MYSQLI_ASSOC);

// Statistics
$total_apps = count($enrollments);
$pending = count(array_filter($enrollments, fn($e) => $e['status'] === 'pending'));
$enrolled = count(array_filter($enrollments, fn($e) => $e['status'] === 'enrolled'));
$total_revenue = array_sum(array_column($enrollments, 'paid_fees'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MB IT Institute</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .modal { display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); overflow-y: auto; padding: 20px; }
        .modal.active { display: flex; align-items: center; justify-content: center; }
        .modal-content { max-height: 90vh; overflow-y: auto; }
        @media print {
            @page { margin: 0; size: A4 portrait; }
            html, body { height: 100%; margin: 0 !important; padding: 0 !important; overflow: hidden; }
            body * { visibility: hidden; }
            #printArea, #printArea * { visibility: visible; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            #printArea { 
                position: absolute; left: 0; top: 0; width: 210mm; height: 297mm; 
                display: block !important; margin: 0; padding: 0; overflow: hidden;
                page-break-after: avoid; page-break-before: avoid;
            }
        }
        .stamp {
            border: 4px double #e11d48;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            transform: rotate(-15deg);
            opacity: 0.8;
            color: #e11d48;
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-black text-white px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center font-bold text-black">MB</div>
            <h1 class="text-xl font-bold tracking-tight">Admin Dashboard</h1>
        </div>
        <div class="flex items-center gap-6">
            <button onclick="toggleModal('addStudentModal')" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg text-sm transition-all text-white font-medium">
                <i class="fas fa-plus mr-2"></i>Manual Admission
            </button>
            <a href="logout.php" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg text-sm transition-all">Logout</a>
        </div>
    </nav>

    <div class="p-6 lg:p-10 max-w-7xl mx-auto">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Total Applications</p>
                <h2 class="text-3xl font-bold mt-1"><?php echo $total_apps; ?></h2>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Pending Review</p>
                <h2 class="text-3xl font-bold mt-1 text-orange-600"><?php echo $pending; ?></h2>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Total Enrolled</p>
                <h2 class="text-3xl font-bold mt-1 text-green-600"><?php echo $enrolled; ?></h2>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-sm font-medium">Total Fees Collected</p>
                <h2 class="text-3xl font-bold mt-1 text-blue-600">Rs. <?php echo number_format($total_revenue); ?></h2>
            </div>
        </div>

        <!-- Main Enrollment Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <h3 class="text-lg font-bold text-gray-900">Student Management</h3>
                    <?php if (isset($_GET['msg'])): ?>
                        <span class="text-sm bg-green-50 text-green-600 px-3 py-1 rounded-full animate-pulse"><?php echo $_GET['msg']; ?></span>
                    <?php endif; ?>
                </div>
                <div class="relative w-full md:w-96">
                    <input type="text" id="studentSearch" onkeyup="filterStudents()" placeholder="Search by name, father's name, phone or course..." 
                        class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-black focus:bg-white outline-none transition-all">
                    <i class="fas fa-search absolute left-3.5 top-3 text-gray-400"></i>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Student & Guardian</th>
                            <th class="px-6 py-4">CNIC / Phone</th>
                            <th class="px-6 py-4">Course Progress</th>
                            <th class="px-6 py-4">Fees</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($enrollments as $enroll): ?>
                        <tr class="hover:bg-gray-50 transition-colors student-row">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900"><?php echo htmlspecialchars($enroll['name']); ?></div>
                                <div class="text-xs text-gray-500">S/O-D/O: <?php echo htmlspecialchars($enroll['father_name'] ?: '---'); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($enroll['cnic_bform'] ?: '---'); ?></div>
                                <div class="text-xs text-gray-500"><?php echo htmlspecialchars($enroll['phone']); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900"><?php echo htmlspecialchars($enroll['course']); ?></div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase
                                    <?php echo match($enroll['course_status']) {
                                        'completed' => 'bg-green-100 text-green-700',
                                        'in-progress' => 'bg-blue-100 text-blue-700',
                                        default => 'bg-gray-100 text-gray-600'
                                    }; ?>">
                                    <?php echo htmlspecialchars($enroll['course_status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    <div class="flex justify-between"><span>Paid:</span> <span class="text-green-600 font-bold">Rs. <?php echo number_format($enroll['paid_fees']); ?></span></div>
                                    <div class="flex justify-between"><span>Rem:</span> <span class="text-red-600 font-bold text-xs">Rs. <?php echo number_format($enroll['remaining_fees']); ?></span></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="admin_api.php?action=update_status" method="POST" id="statusForm_<?php echo $enroll['id']; ?>">
                                    <input type="hidden" name="id" value="<?php echo $enroll['id']; ?>">
                                    <select name="status" onchange="document.getElementById('statusForm_<?php echo $enroll['id']; ?>').submit()"
                                        class="text-[10px] font-bold px-2 py-1 rounded-full border-none focus:ring-2 focus:ring-black cursor-pointer uppercase
                                        <?php 
                                            echo match($enroll['status']) {
                                                'pending' => 'bg-orange-50 text-orange-600',
                                                'contacted' => 'bg-blue-50 text-blue-600',
                                                'enrolled' => 'bg-green-50 text-green-600',
                                                'rejected' => 'bg-red-50 text-red-600',
                                                default => 'bg-gray-100 text-gray-600'
                                            };
                                        ?>">
                                        <option value="pending" <?php echo $enroll['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="contacted" <?php echo $enroll['status'] == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                        <option value="enrolled" <?php echo $enroll['status'] == 'enrolled' ? 'selected' : ''; ?>>Enrolled</option>
                                        <option value="rejected" <?php echo $enroll['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($enroll)); ?>)" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all" title="Edit Details">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="editFees(<?php echo htmlspecialchars(json_encode($enroll)); ?>)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Fees">
                                        <i class="fas fa-coins"></i>
                                    </button>
                                    <button onclick="printStudent(<?php echo htmlspecialchars(json_encode($enroll)); ?>)" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-all" title="Print Admission Letter">
                                        <i class="fas fa-print"></i>
                                    </button>
                                    <a href="admin_api.php?action=delete&id=<?php echo $enroll['id']; ?>" 
                                       onclick="return confirm('Are you sure?')"
                                       class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal: Add Student -->
    <div id="addStudentModal" class="modal">
        <div class="bg-white rounded-2xl p-8 max-w-xl w-full m-4 shadow-2xl modal-content">
            <h3 class="text-2xl font-bold mb-6">Manual Student Admission</h3>
            <form action="admin_api.php?action=manual_add" method="POST" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Student Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Father's Name</label>
                        <input type="text" name="father_name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">CNIC / B-Form</label>
                        <input type="text" name="cnic_bform" placeholder="33100-0000000-0" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone</label>
                        <input type="text" name="phone" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Course</label>
                        <select name="course" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none text-sm">
                            <option value="Web Development">Web Development</option>
                            <option value="Full Stack Development">Full Stack Development</option>
                            <option value="Canva Designing">Canva Designing</option>
                            <option value="Python Programming">Python Programming</option>
                            <option value="Freelancing (Upwork & Fiverr)">Freelancing (Upwork & Fiverr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Course Status</label>
                        <select name="course_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none text-sm font-bold">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In-Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-blue-600">Total Fees (Rs)</label>
                        <input type="number" name="total_fees" placeholder="0" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-green-600">Initial Paid (Rs)</label>
                        <input type="number" name="paid_fees" placeholder="0" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                </div>
                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="toggleModal('addStudentModal')" class="flex-1 px-4 py-3 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold transition-all text-sm">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-black text-white rounded-lg font-bold hover:bg-gray-800 shadow-lg transition-all text-sm">Save Admission</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Student -->
    <div id="editStudentModal" class="modal">
        <div class="bg-white rounded-2xl p-8 max-w-xl w-full m-4 shadow-2xl modal-content">
            <h3 class="text-2xl font-bold mb-6">Edit Student Details</h3>
            <form action="admin_api.php?action=edit_student" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="editStudentId">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Student Name</label>
                        <input type="text" name="name" id="editName" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Father's Name</label>
                        <input type="text" name="father_name" id="editFatherName" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">CNIC / B-Form</label>
                        <input type="text" name="cnic_bform" id="editCnic" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone</label>
                        <input type="text" name="phone" id="editPhone" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                    <input type="email" name="email" id="editEmail" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4 font-bold">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Course</label>
                        <select name="course" id="editCourse" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none text-sm">
                            <option value="Web Development">Web Development</option>
                            <option value="Full Stack Development">Full Stack Development</option>
                            <option value="Canva Designing">Canva Designing</option>
                            <option value="Python Programming">Python Programming</option>
                            <option value="Freelancing (Upwork & Fiverr)">Freelancing (Upwork & Fiverr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-indigo-600">Course Status</label>
                        <select name="course_status" id="editCourseStatus" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none text-sm">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In-Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="toggleModal('editStudentModal')" class="flex-1 px-4 py-3 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold transition-all text-sm">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-black text-white rounded-lg font-bold hover:bg-gray-800 shadow-lg transition-all text-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Fees -->
    <div id="editFeesModal" class="modal">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full m-4 shadow-2xl">
            <h3 class="text-2xl font-bold mb-2">Update Fees</h3>
            <p id="feeStudentName" class="text-gray-500 mb-6 font-medium"></p>
            <form action="admin_api.php?action=update_fees" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="editFeeId">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-blue-600">Total Fees (Rs)</label>
                    <input type="number" name="total_fees" id="editTotalFees" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 text-green-600">Total Paid So Far (Rs)</label>
                    <input type="number" name="paid_fees" id="editPaidFees" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-black outline-none font-bold">
                </div>
                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="toggleModal('editFeesModal')" class="flex-1 px-4 py-3 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold transition-all text-sm">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-black text-white rounded-lg font-bold hover:bg-gray-800 shadow-lg transition-all text-sm">Update Fees</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Print Template (Hidden) -->
    <div id="printArea" class="hidden">
        <div class="bg-white p-6 max-w-4xl mx-auto border-[16px] border-double border-indigo-900 min-h-[296mm] max-h-[296mm] relative overflow-hidden text-black flex flex-col justify-between">
            <!-- Background Watermark -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.04] rotate-[-40deg] select-none">
                <h1 class="text-9xl font-black text-indigo-900">MB IT SKILL</h1>
            </div>

            <div class="relative z-10">
                <!-- Colorful Header -->
                <div class="flex justify-between items-center border-b-8 border-indigo-900 pb-4 mb-6 bg-indigo-50/30 -m-6 p-6 pt-4 rounded-t-lg">
                    <div class="flex items-center gap-6">
                        <img src="./assets/Untitled design (5).jpg" class="w-32 h-32 rounded-2xl shadow-xl border-4 border-white object-cover" alt="MB Logo">
                        <div>
                            <h1 class="text-5xl font-black tracking-tighter text-indigo-900">MB IT SKILL INSTITUTE</h1>
                            <p class="text-xl font-extrabold text-blue-700 mt-1 uppercase tracking-widest">Empowering Next Generation Tech</p>
                            <div class="flex gap-4 mt-3 text-xs font-bold text-gray-600">
                                <span><i class="fas fa-map-marker-alt text-indigo-900 mr-1"></i> Faisalabad, Pakistan</span>
                                <span><i class="fas fa-phone-alt text-indigo-900 mr-1"></i> +92 311 5408514</span>
                                <span><i class="fas fa-envelope text-indigo-900 mr-1"></i> mbitskilinstitute@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-10">
                    <div class="inline-block bg-indigo-900 text-white px-10 py-3 rounded-full shadow-lg">
                        <h2 class="text-2xl font-black uppercase tracking-widest italic">Official Admission Letter</h2>
                    </div>
                </div>

                <!-- Main Details Section -->
                <div class="grid grid-cols-2 gap-10 mb-8 p-6 bg-white rounded-3xl border-2 border-dashed border-indigo-100 shadow-sm">
                    <div class="space-y-6">
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Student Full Name</label>
                            <p id="printName" class="text-2xl font-bold text-indigo-900"></p>
                        </div>
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Guardian / Father's Name</label>
                            <p id="printFather" class="text-2xl font-bold text-indigo-900"></p>
                        </div>
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Identification (CNIC/B-Form)</label>
                            <p id="printCnic" class="text-2xl font-bold text-indigo-900"></p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Enrolled Course</label>
                            <p id="printCourse" class="text-2xl font-black text-blue-800"></p>
                        </div>
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Date of Admission</label>
                            <p id="printDate" class="text-2xl font-bold text-indigo-900"></p>
                        </div>
                        <div class="relative pl-4 border-l-4 border-indigo-500">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Active Contact Number</label>
                            <p id="printPhone" class="text-2xl font-bold text-indigo-900"></p>
                        </div>
                    </div>
                </div>

                <!-- Premium Fee Summary -->
                <div class="bg-gradient-to-r from-indigo-900 to-blue-900 p-8 rounded-3xl shadow-2xl mb-10 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i class="fas fa-coins text-8xl"></i>
                    </div>
                    <h3 class="text-xl font-black mb-6 uppercase tracking-widest border-b border-indigo-400 pb-3 flex justify-between items-center">
                        Financial Statement 
                        <span class="text-xs bg-indigo-500 px-3 py-1 rounded-full">Paid with Invoice</span>
                    </h3>
                    <div class="grid grid-cols-3 gap-8">
                        <div class="bg-indigo-800/50 p-4 rounded-xl backdrop-blur-sm border border-indigo-400/30">
                            <p class="text-xs font-bold text-indigo-200 uppercase mb-2">Registration/Total Fee</p>
                            <p id="printTotalFees" class="text-3xl font-black"></p>
                        </div>
                        <div class="bg-green-600/50 p-4 rounded-xl backdrop-blur-sm border border-green-400/30">
                            <p class="text-xs font-bold text-green-200 uppercase mb-2">Amount Deposited</p>
                            <p id="printPaidFees" class="text-3xl font-black"></p>
                        </div>
                        <div class="bg-red-600/50 p-4 rounded-xl backdrop-blur-sm border border-red-400/30">
                            <p class="text-xs font-bold text-red-200 uppercase mb-2">Pending Balance</p>
                            <p id="printRemFees" class="text-3xl font-black"></p>
                        </div>
                    </div>
                </div>

                <!-- Institute Message & Verification -->
                <div class="flex justify-between items-center bg-indigo-50 border-2 border-indigo-100 p-8 rounded-3xl">
                    <div class="max-w-md">
                        <h4 class="text-lg font-black text-indigo-900 mb-2">Welcome to MB IT SKILL INSTITUTE!</h4>
                        <p class="text-sm text-indigo-800 leading-relaxed font-medium capitalize">
                            We are excited to have you on board. Our goal is to provide you with the best practical skills to excel in the digital world. Keep this digital document for your records.
                        </p>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div class="bg-white p-3 rounded-2xl shadow-lg border-4 border-indigo-900 relative">
                            <img id="printQrCode" src="" class="w-24 h-24" alt="QR Verify">
                            <div class="stamp absolute -top-8 -right-8 w-24 h-24 text-[10px] scale-75 bg-white rounded-full flex items-center justify-center border-4 border-red-500 text-red-500 font-black rotate-[-15deg] shadow-lg">
                                VERIFIED<br>SYSTEM
                            </div>
                        </div>
                        <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mt-2">Digital Identity Verified</p>
                    </div>
                </div>
            </div>

            <!-- Footer Graphic -->
            <div class="mt-8 pt-6 border-t border-indigo-100 text-center relative">
                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.4em]">
                    Computer Generated Digital Admission Confirmation • No Physical Signature Required
                </p>
                <div class="absolute -bottom-10 left-0 right-0 h-4 bg-gradient-to-r from-indigo-900 via-blue-900 to-indigo-900"></div>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('active');
        }

        function editFees(student) {
            document.getElementById('editFeeId').value = student.id;
            document.getElementById('feeStudentName').innerText = "Update Fees for " + student.name;
            document.getElementById('editTotalFees').value = student.total_fees;
            document.getElementById('editPaidFees').value = student.paid_fees;
            toggleModal('editFeesModal');
        }

        function openEditModal(student) {
            document.getElementById('editStudentId').value = student.id;
            document.getElementById('editName').value = student.name;
            document.getElementById('editFatherName').value = student.father_name;
            document.getElementById('editCnic').value = student.cnic_bform;
            document.getElementById('editEmail').value = student.email;
            document.getElementById('editPhone').value = student.phone;
            document.getElementById('editCourse').value = student.course;
            document.getElementById('editCourseStatus').value = student.course_status;
            toggleModal('editStudentModal');
        }

        function filterStudents() {
            const query = document.getElementById('studentSearch').value.toLowerCase();
            const rows = document.querySelectorAll('.student-row');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                // Check if the query matches the text content of the row
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        function printStudent(student) {
            // Fill print template
            document.getElementById('printName').innerText = student.name;
            document.getElementById('printFather').innerText = student.father_name || '---';
            document.getElementById('printCnic').innerText = student.cnic_bform || '---';
            document.getElementById('printCourse').innerText = student.course;
            document.getElementById('printPhone').innerText = student.phone;
            document.getElementById('printDate').innerText = new Date(student.submitted_at || Date.now()).toLocaleDateString('en-PK', {
                year: 'numeric', month: 'long', day: 'numeric'
            });
            document.getElementById('printTotalFees').innerText = 'Rs. ' + parseInt(student.total_fees || 0).toLocaleString();
            document.getElementById('printPaidFees').innerText = 'Rs. ' + parseInt(student.paid_fees || 0).toLocaleString();
            document.getElementById('printRemFees').innerText = 'Rs. ' + parseInt(student.remaining_fees || 0).toLocaleString();

            // Setup Scannable QR Code
            const verifyUrl = window.location.origin + window.location.pathname.replace('admin_dashboard.php', 'verify.php') + '?id=' + student.id;
            const qrImg = document.getElementById('printQrCode');
            
            // Set source and wait for load
            qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=312e81&data=${encodeURIComponent(verifyUrl)}`;

            // Perform Print after image load
            if (qrImg.complete) {
                window.print();
            } else {
                qrImg.onload = function() {
                    window.print();
                    this.onload = null;
                };
                // Fallback timeout
                setTimeout(() => {
                    if (qrImg.onload) {
                        window.print();
                        qrImg.onload = null;
                    }
                }, 1500);
            }
        }
    </script>
</body>
</html>
