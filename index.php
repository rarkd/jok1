<?php
// index.php
session_start();

function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joki Tugas - Professional Assignment Service</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#10b981',
                        accent: '#8b5cf6',
                        dark: '#1e293b',
                        light: '#f8fafc'
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #10b981 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen font-['Inter']">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-sm border-b border-gray-200">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                        <i class="fas fa-file-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Joki<span class="text-blue-600">Tugas</span></h1>
                        <p class="text-xs text-gray-500 -mt-1">Professional Assignment Service</p>
                    </div>
                </div>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
                    <a href="#services" class="text-gray-700 hover:text-blue-600 font-medium transition">Services</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-blue-600 font-medium transition">How It Works</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
                </nav>
                
                <div class="flex items-center space-x-3">
                    <?php if (isCustomerLoggedIn()): ?>
                        <a href="customer/" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                    <?php elseif (isAdminLoggedIn()): ?>
                        <a href="admin/" class="bg-gradient-to-r from-green-600 to-teal-600 text-white px-5 py-2 rounded-lg font-medium hover:from-green-700 hover:to-teal-700 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-cogs mr-2"></i>Admin Panel
                        </a>
                    <?php else: ?>
                        <a href="customer/login.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-user mr-2"></i>Customer Login
                        </a>
                        <a href="admin/login.php" class="hidden sm:inline-block bg-gradient-to-r from-green-600 to-teal-600 text-white px-5 py-2 rounded-lg font-medium hover:from-green-700 hover:to-teal-700 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-shield-alt mr-2"></i>Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-16 md:py-24 relative overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-blue-500/5 to-transparent"></div>
            <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-gradient-to-r from-indigo-500/5 to-transparent rounded-r-full"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <h1 class="text-4xl md:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        Professional <span class="gradient-bg text-transparent bg-clip-text">Assignment</span> Help
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-2xl">
                        Get your PowerPoint presentations and Word documents done by experts quickly and affordably. 
                        Focus on what matters most while we handle your assignments.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="customer/login.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl pulse-animation flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-3"></i>Submit Your Task
                        </a>
                        <a href="#how-it-works" class="bg-white text-gray-800 px-8 py-4 rounded-xl font-bold text-lg border-2 border-gray-200 hover:border-blue-500 transition-all flex items-center justify-center">
                            <i class="fas fa-play-circle mr-3"></i>See How It Works
                        </a>
                    </div>
                    <div class="mt-8 flex items-center space-x-6 text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>100% Secure</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                            <span>Fast Delivery</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-medal text-blue-500 mr-2"></i>
                            <span>Quality Guaranteed</span>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <div class="w-80 h-80 md:w-96 md:h-96 rounded-full gradient-bg opacity-10 absolute -top-10 -left-10 animate-pulse"></div>
                        <div class="w-80 h-80 md:w-96 md:h-96 rounded-full gradient-bg opacity-5 absolute top-10 -right-10 animate-pulse delay-1000"></div>
                        <div class="relative glass-effect rounded-3xl p-8 backdrop-blur-xl border border-white/30 shadow-2xl">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white/80 rounded-xl p-4 shadow">
                                    <div class="w-12 h-12 rounded-lg gradient-bg flex items-center justify-center mb-3">
                                        <i class="fas fa-file-word text-white text-xl"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Word Docs</h3>
                                    <p class="text-sm text-gray-600">Essays, Reports</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-4 shadow">
                                    <div class="w-12 h-12 rounded-lg gradient-bg flex items-center justify-center mb-3">
                                        <i class="fas fa-file-powerpoint text-white text-xl"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Presentations</h3>
                                    <p class="text-sm text-gray-600">Slides, PPT</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-4 shadow mt-4">
                                    <div class="w-12 h-12 rounded-lg gradient-bg flex items-center justify-center mb-3">
                                        <i class="fas fa-clock text-white text-xl"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Fast Turnaround</h3>
                                    <p class="text-sm text-gray-600">24-48 Hours</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-4 shadow mt-4">
                                    <div class="w-12 h-12 rounded-lg gradient-bg flex items-center justify-center mb-3">
                                        <i class="fas fa-shield-alt text-white text-xl"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Secure</h3>
                                    <p class="text-sm text-gray-600">Confidential</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 md:py-24 bg-gradient-to-b from-white to-blue-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our <span class="gradient-bg text-transparent bg-clip-text">Premium</span> Services</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We specialize in creating high-quality academic documents tailored to your specific requirements
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl shadow-xl hover-lift p-8 border border-gray-100">
                    <div class="w-16 h-16 rounded-xl gradient-bg flex items-center justify-center mb-6">
                        <i class="fas fa-file-word text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Word Documents</h3>
                    <p class="text-gray-600 mb-6">
                        Professional writing and formatting for essays, reports, theses, research papers, and other Word documents with impeccable grammar and structure.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>APA/MLA/Chicago Style</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Proofreading & Editing</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Plagiarism Free</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl hover-lift p-8 border border-gray-100">
                    <div class="w-16 h-16 rounded-xl gradient-bg flex items-center justify-center mb-6">
                        <i class="fas fa-file-powerpoint text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">PowerPoint Presentations</h3>
                    <p class="text-gray-600 mb-6">
                        Eye-catching slides with professional design, animations, and clear content structure that will captivate your audience.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Custom Templates</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Visual Graphics</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Speaker Notes</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl hover-lift p-8 border border-gray-100">
                    <div class="w-16 h-16 rounded-xl gradient-bg flex items-center justify-center mb-6">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Fast Delivery</h3>
                    <p class="text-gray-600 mb-6">
                        Quick turnaround times without compromising on quality. Express options available for urgent assignments.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>24-Hour Express</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>48-Hour Standard</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Weekly Projects</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It <span class="gradient-bg text-transparent bg-clip-text">Works</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Simple steps to get your assignment done professionally
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-2xl gradient-bg flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-2xl font-bold text-white">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Get Access Token</h3>
                    <p class="text-gray-600">
                        Receive your unique access token from admin to start submitting tasks
                    </p>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-2xl gradient-bg flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-2xl font-bold text-white">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Submit Task</h3>
                    <p class="text-gray-600">
                        Upload your document with detailed requirements and specifications
                    </p>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-2xl gradient-bg flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-2xl font-bold text-white">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Expert Processing</h3>
                    <p class="text-gray-600">
                        Our experts work on your assignment with attention to detail
                    </p>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-2xl gradient-bg flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-2xl font-bold text-white">4</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Download Result</h3>
                    <p class="text-gray-600">
                        Get your completed document delivered securely to your dashboard
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">1000+</div>
                    <div class="text-blue-100">Tasks Completed</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">98%</div>
                    <div class="text-blue-100">Client Satisfaction</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">24/7</div>
                    <div class="text-blue-100">Support Available</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">500+</div>
                    <div class="text-blue-100">Happy Customers</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Our <span class="gradient-bg text-transparent bg-clip-text">Clients Say</span></h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Hear from students who have successfully used our services
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold">
                            A
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Ahmad R.</h4>
                            <p class="text-gray-600 text-sm">University Student</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "The PowerPoint presentation they made for my business class was amazing! Got an A+ and my professor was impressed."
                    </p>
                    <div class="flex text-yellow-400 mt-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold">
                            S
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Siti M.</h4>
                            <p class="text-gray-600 text-sm">Graduate Student</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "Saved me so much time on my thesis paper. The formatting and citations were perfect. Highly recommended!"
                    </p>
                    <div class="flex text-yellow-400 mt-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold">
                            B
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Budi K.</h4>
                            <p class="text-gray-600 text-sm">College Student</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "Fast delivery and excellent quality. They understood exactly what I needed for my presentation slides."
                    </p>
                    <div class="flex text-yellow-400 mt-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 md:py-24 bg-gradient-to-r from-blue-600 to-indigo-700">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto mb-10">
                Join thousands of satisfied students who trust us with their assignments
            </p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="customer/login.php" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl flex items-center justify-center">
                    <i class="fas fa-user-plus mr-3"></i>Create Account
                </a>
                <a href="customer/login.php" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/10 transition-all flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-3"></i>Login Now
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold ml-3">Joki<span class="text-blue-400">Tugas</span></h3>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Professional assignment help service for students worldwide.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Word Documents</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">PowerPoint Presentations</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Research Papers</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Thesis Writing</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Company</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">How It Works</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Pricing</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Contact Info</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                            <span>123 Education Street, Learning City</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-3"></i>
                            <span>support@jokitugas.com</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone mt-1 mr-3"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500">
                <p>&copy; 2023 JokiTugas. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>