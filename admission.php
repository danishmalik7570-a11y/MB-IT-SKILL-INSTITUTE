<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO Meta Tags -->
    <title>Apply Now | 50% OFF Live Web Development & Freelancing Courses</title>
    <meta name="description"
        content="Join MB IT Skill Institute. 100% Live Classes, No Recorded Videos. Learn Web Development, Python, and Freelancing (Upwork/Fiverr). Get 50% OFF for a limited time.">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="./assets/Untitled design (5).jpg">
    <link rel="apple-touch-icon" href="./assets/Untitled design (5).jpg">

    <!-- Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        .gradient-text {
            background: linear-gradient(135deg, #000000 0%, #434343 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .offer-badge {
            animation: pulse 2s infinite;
        }
    </style>
</head>

<body class="bg-gray-50 antialiased selection:bg-black selection:text-white">
    
    <!-- Navigation (Simplified for Landing Page) -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 transition-all duration-300 overflow-hidden">
        <div class="w-full max-w-full mx-auto px-3 md:px-4 py-3 flex justify-between items-center box-border">
            <a href="/" class="flex items-center gap-2 no-underline flex-shrink-0">
                <img src="./assets/Untitled design (5).jpg" alt="MB Logo" class="w-9 h-9 md:w-10 md:h-10 rounded-lg shadow-sm flex-shrink-0">
                <span class="text-base md:text-xl font-bold text-gray-900 tracking-tight whitespace-nowrap">MB IT Institute</span>
            </a>
            <div class="hidden md:flex items-center gap-6">
                <div class="flex items-center gap-2 text-sm font-medium text-green-600 bg-green-50 px-3 py-1 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Admissions Open
                </div>
                <a href="#admissionForm" class="bg-black text-white px-6 py-2.5 rounded-full font-semibold hover:bg-gray-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 no-underline">
                    Apply Now
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-white">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
            <div class="absolute -top-[20%] -right-[10%] w-[70%] h-[70%] bg-purple-50 rounded-full blur-3xl opacity-60 mix-blend-multiply filter"></div>
            <div class="absolute -bottom-[20%] -left-[10%] w-[70%] h-[70%] bg-blue-50 rounded-full blur-3xl opacity-60 mix-blend-multiply filter"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <!-- Hero Content -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 text-red-600 font-bold text-sm mb-6 border border-red-100 offer-badge">
                        <i class="fas fa-tag"></i> 50% OFF - Limited Time Offer
                    </div>
                    <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                        Master Skills That <br>
                        <span class="gradient-text">Pay In Dollars</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Join the <span class="font-bold text-black">Top 1% of Freelancers</span>. Forget boring recorded videos—experience 100% Live Interactive Classes with industry experts.
                    </p>
                    
                    <div class="flex flex-wrap justify-center lg:justify-start gap-4 mb-12">
                        <div class="flex items-center gap-2 bg-gray-50 px-4 py-3 rounded-xl border border-gray-100">
                            <i class="fas fa-video text-red-500"></i>
                            <span class="font-semibold text-gray-700">Live Classes</span>
                        </div>
                        <div class="flex items-center gap-2 bg-gray-50 px-4 py-3 rounded-xl border border-gray-100">
                            <i class="fas fa-money-bill-wave text-green-500"></i>
                            <span class="font-semibold text-gray-700">Project Based</span>
                        </div>
                        <div class="flex items-center gap-2 bg-gray-50 px-4 py-3 rounded-xl border border-gray-100">
                            <i class="fas fa-laptop-code text-blue-500"></i>
                            <span class="font-semibold text-gray-700">Mentorship</span>
                        </div>
                    </div>

                    <a href="#admissionForm" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto px-8 py-4 bg-black text-white rounded-xl font-bold text-lg hover:bg-gray-800 transition-all shadow-xl hover:shadow-2xl no-underline">
                        <span>Get 50% Discount Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Hero Image/Visual -->
                <div class="lg:w-1/2 relative lg:h-[600px] w-full flex items-center justify-center">
                    <div class="relative w-full max-w-lg aspect-square">
                        <!-- Freelancing Platforms Orbit -->
                        <div class="absolute inset-0 animate-spin-slow" style="animation-duration: 20s;">
                            <!-- Icons positioned in circle -->
                        </div>
                        
                        <!-- Central Card -->
                        <div class="glass-card absolute inset-4 lg:inset-10 rounded-3xl p-8 flex flex-col justify-center items-center text-center animate-float">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
                                <i class="fas fa-graduation-cap text-3xl text-green-600"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Fast-Track Career</h3>
                            <p class="text-gray-500 mb-6">Learn directly from Muneeza Bilal, a Top Rated Freelancer.</p>
                            
                            <div class="w-full h-px bg-gray-100 mb-6"></div>
                            
                            <p class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-4">Master These Platforms</p>
                            <div class="flex items-center justify-center gap-4 md:gap-6 text-2xl md:text-3xl text-gray-400 grayscale hover:grayscale-0 transition-all duration-300">
                                <i class="fab fa-upwork hover:text-green-500 cursor-pointer transform hover:scale-110 transition-transform"></i> <!-- Upwork -->
                                <span class="font-bold font-serif hover:text-green-500 cursor-pointer transform hover:scale-110 transition-transform">Fiverr.</span>
                                <i class="fab fa-linkedin hover:text-blue-600 cursor-pointer transform hover:scale-110 transition-transform"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Why Us Section -->
    <section class="py-20 bg-black text-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-400 font-bold uppercase tracking-wider text-sm">Why MB IT Institute?</span>
                <h2 class="text-3xl md:text-5xl font-bold mt-3 mb-6">Not Just Courses.<br>Real Career Transformation.</h2>
                <p class="text-gray-400 text-lg">Most institutes give you recorded videos and leave you alone. We engage with you daily.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 hover:border-blue-500 transition-colors group">
                    <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 transition-colors">
                        <i class="fas fa-ban text-2xl text-blue-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">No Recorded Videos</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Stop wasting time on outdated pre-recorded lectures. Our classes are 100% live, interactive, and updated with current market trends.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 hover:border-green-500 transition-colors group">
                    <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 transition-colors">
                        <i class="fas fa-dollar-sign text-2xl text-green-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Freelancing Mastery</h3>
                    <p class="text-gray-400 leading-relaxed">
                        We don't just teach code; we teach you how to sell it. Specialized training for <strong>Upwork, Fiverr, and LinkedIn</strong> to help you earn in dollars.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 hover:border-purple-500 transition-colors group">
                    <div class="w-14 h-14 bg-purple-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-500 transition-colors">
                        <i class="fas fa-rocket text-2xl text-purple-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Launch Your Career</h3>
                    <p class="text-gray-400 leading-relaxed">
                        From portfolio building to client communication, we cover everything you need to start your career as a professional freelancer or developer.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission Form Section -->
    <section id="admissionForm" class="py-24 bg-gray-50 relative">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="bg-black p-8 md:p-12 text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-black z-0"></div>
                    <div class="relative z-10">
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Secure Your Seat</h2>
                        <p class="text-gray-400">Fill out the form below to claim your 50% discount.</p>
                    </div>
                </div>

                <div class="p-8 md:p-12">
                    <form id="enrollmentForm" class="space-y-6">
                        <!-- Student Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-900 mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" required
                                    class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                    placeholder="Enter your name">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-900 mb-2">Phone / WhatsApp <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" required
                                    class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                    placeholder="0300 0000000">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-900 mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required
                                    class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                    placeholder="you@email.com">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-900 mb-2">Select Course <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select name="course" required
                                        class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium appearance-none cursor-pointer">
                                        <option value="">Choose your path...</option>
                                        <option value="Web Development">Web Development (Frontend + Backend)</option>
                                        <option value="Full Stack Development">Full Stack Development (MERN)</option>
                                        <option value="Python Programming">Python & AI Basics</option>
                                        <option value="Graphic Design">Graphic Design & Branding</option>
                                        <option value="Freelancing">Freelancing Mastery (Upwork/Fiverr)</option>
                                        <option value="Office Management">Office Automation</option>
                                    </select>
                                    <div class="absolute right-5 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Collapsible optional fields -->
                        <div class="pt-4">
                            <button type="button" id="toggleOptional" class="text-sm text-gray-500 font-medium flex items-center gap-2 hover:text-black transition-colors">
                                <i class="fas fa-plus-circle"></i> Add more details (Address, Father's Name)
                            </button>
                            
                            <div id="optionalFields" class="hidden mt-6 space-y-6 animate-fade-in-down">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-900 mb-2">Father's Name</label>
                                        <input type="text" name="father_name"
                                            class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                            placeholder="Father's Name">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-900 mb-2">Qualification</label>
                                        <input type="text" name="qualification"
                                            class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                            placeholder="Your last degree">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-900 mb-2">Address</label>
                                    <textarea name="address" rows="2"
                                        class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                        placeholder="City, Area..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-900 mb-2">Message (Optional)</label>
                                    <textarea name="message" rows="2"
                                        class="w-full px-5 py-4 bg-gray-50 rounded-xl border-2 border-transparent focus:bg-white focus:border-black outline-none transition-all font-medium"
                                        placeholder="Tell us about your goals..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" id="submitBtn"
                                class="w-full py-4 bg-black text-white rounded-xl font-bold text-lg hover:bg-gray-800 transition-all transform hover:-translate-y-1 shadow-lg flex items-center justify-center gap-2">
                                <span>Complete Application</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                            <p class="text-center text-xs text-gray-400 mt-4">
                                By submitting, you agree to receive updates on WhatsApp/Email.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-12">
        <div class="container mx-auto px-4 text-center">
            <a href="/" class="flex items-center justify-center gap-3 no-underline mb-6">
                <img src="./assets/Untitled design (5).jpg" alt="MB Logo" class="w-12 h-12 rounded-lg grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all">
            </a>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">
                MB IT Skill Institute is dedicated to empowering the next generation of tech leaders and freelancers in Pakistan.
            </p>
            <div class="flex justify-center gap-6 mb-8">
                <a href="https://wa.me/923115408514" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-green-500 hover:text-white transition-all"><i class="fab fa-whatsapp"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-blue-600 hover:text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-pink-600 hover:text-white transition-all"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="text-sm text-gray-400">© 2025 MB IT Skill Institute. All rights reserved.</p>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/923115408514" target="_blank" class="fixed bottom-6 right-6 z-50 bg-[#25D366] text-white p-4 rounded-full shadow-2xl hover:bg-[#20bd5a] transition-all duration-300 hover:scale-110 flex items-center justify-center group">
        <span class="absolute right-full mr-4 bg-white text-gray-900 px-4 py-2 rounded-lg shadow-lg text-sm font-bold whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
            Chat with us
        </span>
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>

    <!-- Status Modal -->
    <div id="statusModal" class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300 text-center">
            <!-- Loading -->
            <div id="modalLoading">
                <div class="inline-block w-16 h-16 border-4 border-gray-100 border-t-black rounded-full animate-spin mb-4"></div>
                <h3 class="text-xl font-bold text-gray-900">Processing...</h3>
                <p class="text-gray-500 mt-2">Securing your spot.</p>
            </div>
            <!-- Success -->
            <div id="modalSuccess" class="hidden">
                <div class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900">Registration Successful!</h3>
                <p class="text-gray-500 mt-2 mb-6">Welcome to the family. We will contact you shortly.</p>
                <a href="index.html" class="block w-full py-3 bg-black text-white rounded-xl font-bold no-underline hover:bg-gray-800">Back to Home</a>
            </div>
            <!-- Error -->
            <div id="modalError" class="hidden">
                <div class="w-20 h-20 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-times"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Something went wrong</h3>
                <p id="errorText" class="text-gray-500 mt-2 mb-6">Please try again.</p>
                <button onclick="closeStatusModal()" class="block w-full py-3 bg-gray-100 text-gray-900 rounded-xl font-bold hover:bg-gray-200">Try Again</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Toggle Optional Fields
        const toggleBtn = document.getElementById('toggleOptional');
        const optionalFields = document.getElementById('optionalFields');
        
        toggleBtn.addEventListener('click', () => {
            optionalFields.classList.toggle('hidden');
            const isHidden = optionalFields.classList.contains('hidden');
            toggleBtn.innerHTML = isHidden 
                ? '<i class="fas fa-plus-circle"></i> Add more details (Address, Father\'s Name)' 
                : '<i class="fas fa-minus-circle"></i> Show less';
        });

        // Form Submission Logic
        const modal = document.getElementById('statusModal');
        const modalContent = modal.querySelector('div');

        function showStatusModal(state, message = '') {
            modal.classList.remove('hidden');
            void modal.offsetWidth; // Trigger reflow
            modal.classList.remove('opacity-0');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');

            ['modalLoading', 'modalSuccess', 'modalError'].forEach(id => {
                document.getElementById(id).classList.add('hidden');
            });

            if (state === 'loading') document.getElementById('modalLoading').classList.remove('hidden');
            if (state === 'success') document.getElementById('modalSuccess').classList.remove('hidden');
            if (state === 'error') {
                document.getElementById('modalError').classList.remove('hidden');
                document.getElementById('errorText').innerText = message;
            }
        }

        function closeStatusModal() {
            modal.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        document.getElementById('enrollmentForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            showStatusModal('loading');

            const formData = new FormData(e.target);
            
            // Reconstruct payload for backend
            const payload = new FormData();
            payload.append('name', formData.get('name'));
            payload.append('email', formData.get('email'));
            payload.append('phone', formData.get('phone'));
            payload.append('course', formData.get('course'));
            
            // Optional fields - send empty strings if not present to avoid server warnings if it checks
            payload.append('father_name', formData.get('father_name') || '');
            
            // Construct detailed message to include extra fields that might not have their own column
            let detailedMessage = formData.get('message') || "";
            if (formData.get('address')) detailedMessage += `\nAddress: ${formData.get('address')}`;
            if (formData.get('qualification')) detailedMessage += `\nQualification: ${formData.get('qualification')}`;
            
            payload.append('message', detailedMessage);

            try {
                const response = await fetch('submit_enrollment.php', {
                    method: 'POST',
                    body: payload
                });
                const result = await response.json();
                
                if (result.success) {
                    showStatusModal('success');
                    e.target.reset();
                } else {
                    throw new Error(result.message || 'Submission failed');
                }
            } catch (error) {
                showStatusModal('error', error.message);
            }
        });
    </script>
</body>
</html>
