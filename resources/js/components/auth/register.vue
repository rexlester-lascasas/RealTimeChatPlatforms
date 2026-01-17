<script setup>
    import { ref , reactive} from 'vue';
    import axios from 'axios';
    import { useRouter } from 'vue-router';

    const router = useRouter();

    const form = reactive({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });


    // Errors   Handling

    const errors = reactive({});
    const loading = ref(false);
    const message = ref('');
    const messageType = ref(''); // 'success' or 'error'

    const submitForm = async () =>{
        loading.value = true;
        message.value = '';
        clearErrors();


        try{
            const response = await axios.post('/api/register', form);

            message.value = response.data.message;
            clearErrors();
            messageType.value = 'success';

          
            setTimeout(() => {
                router.push('/');
            },2000);

        }catch(error){
            if(error.response?.status === 422){
                clearErrors();

               Object.keys(error.response.data.errors).forEach(key => {
                errors[key] = error.response.data.errors[key][0];
            });
             message.value = 'Please fix the errors below.';

                
            
        } else if(error.response?.status === 500){
            message.value = 'Server error occurred. Please try again later.';

        }else {
            message.value = 'Network error. Please check your connection.';
        }

            messageType.value = 'error';
        }finally{
            loading.value = false;
        }
    }

    const clearError = (field) => {
    if (errors[field]) {
        delete errors[field];
    }
};

const clearErrors = () => {
    Object.keys(errors).forEach(key => delete errors[key]);
};

</script>



<template>


<body class="bg-gradient-to-br from-blue-50 to-cyan-50 min-h-screen flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="w-12 h-12 gradient-accent rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-xl">💬</span>
                </div>
                <span class="text-3xl font-bold">RealChat</span>
            </div>
            <h1 class="text-3xl font-bold mb-2">Create Account</h1>
            <p class="text-gray-600">Join millions connecting in real-time</p>
        </div>

        <!-- Sign Up Form -->
        <div class="bg-white rounded-2xl shadow-lg p-8 space-y-6">
            <form  @submit.prevent="submitForm" class="space-y-4">
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Full Name</label>
                    <input v-model="form.name"    @input="clearError('name')"
  type="text" placeholder="John Doe"  :class="{
                        'input-field': true,
                        'border-red-500': errors.name
                    }"  required>
                  <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name }}</p>

                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Email Address</label>
                    <input v-model="form.email" @input="clearError('email')" :class="{
                        'input-field': true,
                        'border-red-500': errors.email
                    }"  type="email" placeholder="you@example.com" class="input-field" required>
                    <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>

                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Password</label>
                    <input type="password" v-model="form.password" @input="clearError('password')" :class="{
                        'input-field': true,
                        'border-red-500': errors.password
                    }" placeholder="Create a strong password" class="input-field" required>
                         <p v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password }}</p>

                    <p class="text-xs text-gray-500 mt-2">At least 8 characters with uppercase, lowercase, and numbers</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Confirm Password</label>
                    <input type="password" v-model="form.password_confirmation" @input="clearError('password_confirmation')"  :class="{
                        'input-field': true,
                        'border-red-500': errors.password_confirmation
                    }"  placeholder="Confirm your password" class="input-field" required>
                                    <p v-if="errors.password_confirmation" class="text-red-500 text-xs mt-1">{{ errors.password_confirmation }}</p>

                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start gap-3 py-2">
                    <input type="checkbox" id="terms" class="w-5 h-5 mt-1 rounded border-gray-300 text-blue-600 cursor-pointer" required>
                    <label for="terms" class="text-sm text-gray-600 cursor-pointer">
                        I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
                    </label>
                </div>

                <!-- Sign Up Button -->
                <button type="submit" :disabled="loading"   :class="{
                    'w-full py-3 gradient-accent text-white font-bold rounded-lg hover:shadow-lg smooth-transition mt-6': true,
                    'opacity-50 cursor-not-allowed': loading
                }" >
                 <span v-if="loading">Creating Account...</span>
                                 <span v-else>Create Account</span>

                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-3">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-sm text-gray-500">or</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <!-- Social Sign Up -->
            <div class="space-y-3">
                <button class="w-full py-3 border border-gray-300 text-gray-900 font-semibold rounded-lg hover:bg-gray-50 smooth-transition flex items-center justify-center gap-2">
                    <span>🔵</span> Continue with Google
                </button>
                <button class="w-full py-3 border border-gray-300 text-gray-900 font-semibold rounded-lg hover:bg-gray-50 smooth-transition flex items-center justify-center gap-2">
                    <span>🍎</span> Continue with Apple
                </button>
            </div>

            <!-- Sign In Link -->
            <p class="text-center text-gray-600 text-sm">
                Already have an account? <a href="login.html" class="text-blue-600 font-semibold hover:underline">Sign In</a>
            </p>
        </div>

        <!-- Trust Badge -->
        <div class="text-center mt-8 text-sm text-gray-600">
            <p>🔒 Your data is encrypted and secure</p>
        </div>
    </div>
</body>

</template>