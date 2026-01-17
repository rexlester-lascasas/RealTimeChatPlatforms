<script setup>
    import { ref , onMounted , computed } from 'vue';
    import axios from 'axios';
    import { useRouter } from 'vue-router';

    const router = useRouter();

    const login = () =>{
        router.push('/login');

    }

    const register = () => {
    router.push("/register");
};






</script>

<template>

  <body class="bg-white text-gray-900">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gradient-accent rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">💬</span>
                </div>
                <span class="text-2xl font-bold">RealChat</span>
            </div>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-gray-700 hover:text-blue-600 smooth-transition">Features</a>
                <a href="#pricing" class="text-gray-700 hover:text-blue-600 smooth-transition">Pricing</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 smooth-transition">Docs</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 smooth-transition">Blog</a>
            </div>
            
            <div class="flex items-center gap-4">
                <button @click="register" class="text-gray-700 hover:text-blue-600 smooth-transition font-medium">Sign In</button>
                <button class="px-6 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 smooth-transition font-medium">Get Started</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="space-y-6">
                    <div class="inline-block px-4 py-2 bg-blue-50 border border-blue-200 rounded-full">
                        <span class="text-blue-600 text-sm font-medium">✨ Instant. Secure. Real-time</span>
                    </div>
                    
                    <h1 class="text-5xl lg:text-6xl leading-tight">
                        Connect <span class="gradient-accent bg-clip-text text-transparent">instantly</span> with everyone
                    </h1>
                    
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Experience seamless real-time communication with crystal-clear conversations, end-to-end encryption, and lightning-fast delivery.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button class="px-8 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700 smooth-transition font-medium text-lg">
                            Start Chatting Free
                        </button>
                        <button class="px-8 py-3 border-2 border-gray-300 text-gray-900 rounded-full hover:border-blue-600 hover:text-blue-600 smooth-transition font-medium text-lg">
                            Watch Demo
                        </button>
                    </div>
                </div>
                
                <!-- Hero Image -->
                <div class="relative h-96 md:h-full min-h-96">
                    <div class="absolute inset-0 gradient-accent rounded-2xl opacity-10"></div>
                    <div class="absolute inset-4 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl border border-gray-200 flex items-center justify-center">
                        <div class="text-center space-y-4">
                            <div class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-4xl">💬</span>
                            </div>
                            <p class="text-gray-600 font-medium">Live conversations at your fingertips</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 px-6 bg-gradient-to-r from-blue-50 to-cyan-50 border-y border-gray-200">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-blue-600">2M+</div>
                    <p class="text-gray-600 mt-2">Active Users</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600">50ms</div>
                    <p class="text-gray-600 mt-2">Average Latency</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600">99.9%</div>
                    <p class="text-gray-600 mt-2">Uptime</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600">150+</div>
                    <p class="text-gray-600 mt-2">Countries</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Powerful Features</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Everything you need for seamless communication</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">⚡</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Lightning Fast</h3>
                    <p class="text-gray-600">Messages delivered in milliseconds with our optimized network infrastructure</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">End-to-End Encryption</h3>
                    <p class="text-gray-600">Military-grade encryption ensures your conversations stay private and secure</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">👥</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Group Chats</h3>
                    <p class="text-gray-600">Collaborate with unlimited group conversations and team channels</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Cross-Platform</h3>
                    <p class="text-gray-600">Works seamlessly on iOS, Android, Web, and Desktop applications</p>
                </div>
                
                <!-- Feature 5 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🔔</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Smart Notifications</h3>
                    <p class="text-gray-600">Intelligent alerts that know when you're available and engaged</p>
                </div>
                
                <!-- Feature 6 -->
                <div class="feature-card p-8 rounded-xl smooth-transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Customizable UI</h3>
                    <p class="text-gray-600">Personalize your experience with themes, emojis, and rich media support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-6 gradient-accent">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Transform Your Communication?</h2>
            <p class="text-xl text-blue-100 mb-8">Join millions of users experiencing the future of instant messaging</p>
            <button class="px-10 py-4 bg-white text-blue-600 rounded-full hover:bg-gray-50 smooth-transition font-bold text-lg">
                Start Your Free Trial Today
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold text-white mb-4">Product</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white smooth-transition">Features</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Security</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Company</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white smooth-transition">About</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Blog</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Careers</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white smooth-transition">Privacy</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Terms</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Cookies</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4">Connect</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white smooth-transition">Twitter</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">GitHub</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p>&copy; 2025 RealChat. All rights reserved.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white smooth-transition">Support</a>
                    <a href="#" class="hover:text-white smooth-transition">Status</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</template>