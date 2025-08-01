<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" id="multiStepForm">
        @csrf

        <!-- STEP 1 -->
        <div id="step1">
            <h2 class="text-lg font-bold mb-4">Step 1: Basic Information</h2>

            <x-input-label for="name" :value="'Name'" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required />

            <x-input-label for="email" :value="'Email'" class="mt-4" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required />

            <x-input-label for="mobile" :value="'Mobile'" class="mt-4" />
            <x-text-input id="mobile" class="block mt-1 w-full" type="text" name="mobile" required />

            <x-input-label for="password" :value="'Password'" class="mt-4" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />

            <x-input-label for="password_confirmation" :value="'Confirm Password'" class="mt-4" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />

            <div class="flex justify-end mt-6">
                <x-primary-button type="button" onclick="validateStep1()">Next</x-primary-button>
            </div>
        </div>

        <!-- STEP 2 -->
        <div id="step2" style="display: none;">
            <h2 class="text-lg font-bold mb-4">Step 2: Program Information</h2>

            <x-input-label for="category" :value="'Category'" />
            <select name="category" id="category" class="block w-full mt-1" onchange="updateCountries()">
                <option value="">Select</option>
                <option value="immigration">Immigration</option>
                <option value="education">Education</option>
            </select>

            <x-input-label for="country" :value="'Preferred Country'" class="mt-4" />
            <select name="country" id="country" class="block w-full mt-1">
                <option value="">Select country</option>
            </select>

            <x-input-label for="visa_type" :value="'Visa Type'" class="mt-4" />
            <select name="visa_type" id="visa_type" class="block w-full mt-1">
                <option value="">Select</option>
                <option value="PR">PR</option>
                <option value="PNP">PNP</option>
                <option value="Study">Study</option>
                <option value="Family">Family</option>
            </select>

            <x-input-label for="passport" :value="'Do you have a valid passport?'" class="mt-4" />
            <select name="passport" id="passport" class="block w-full mt-1">
                <option value="">Select</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>

            <div class="flex justify-between mt-6">
                <x-primary-button type="button" onclick="goToStep(1)">Back</x-primary-button>
                <x-primary-button type="button" onclick="validateStep2()">Next</x-primary-button>
            </div>
        </div>

        <!-- STEP 3 -->
        <div id="step3" style="display: none;">
            <h2 class="text-lg font-bold mb-4">Step 3: Personal & Career Info</h2>

            <x-input-label for="age" :value="'Age'" />
            <x-text-input id="age" class="block mt-1 w-full" type="number" name="age" required />

            <x-input-label for="qualification" :value="'Qualification'" class="mt-4" />
            <x-text-input id="qualification" class="block mt-1 w-full" type="text" name="qualification" required />

            <x-input-label for="job_title" :value="'Job Title'" class="mt-4" />
            <x-text-input id="job_title" class="block mt-1 w-full" type="text" name="job_title" required />

            <x-input-label for="experience" :value="'Years of Experience'" class="mt-4" />
            <x-text-input id="experience" class="block mt-1 w-full" type="number" name="experience" required />

            <x-input-label for="language" :value="'Language Proficiency (IELTS, PTE, etc.)'" class="mt-4" />
            <x-text-input id="language" class="block mt-1 w-full" type="text" name="language" required />

            <div class="flex justify-between mt-6">
                <x-primary-button type="button" onclick="goToStep(2)">Back</x-primary-button>
                <x-primary-button type="submit">Register</x-primary-button>
            </div>
        </div>
    </form>

    <script>
        function goToStep(step) {
            ['step1', 'step2', 'step3'].forEach(id => {
                document.getElementById(id).style.display = 'none';
            });
            document.getElementById('step' + step).style.display = 'block';
        }

        function updateCountries() {
            const category = document.getElementById('category').value;
            const countrySelect = document.getElementById('country');
            let countries = [];

            if (category === 'immigration') {
                countries = ['Canada', 'Australia', 'Germany'];
            } else if (category === 'education') {
                countries = ['Canada', 'Australia', 'Iceland'];
            }

            countrySelect.innerHTML = '<option value="">Select country</option>';
            countries.forEach(country => {
                const option = document.createElement('option');
                option.value = country;
                option.textContent = country;
                countrySelect.appendChild(option);
            });
        }

        function validateStep1() {
            const fields = ['name', 'email', 'mobile', 'password', 'password_confirmation'];
            if (fields.every(id => document.getElementById(id).value.trim() !== '')) {
                goToStep(2);
            } else {
                alert('Please fill all fields in Step 1.');
            }
        }

        function validateStep2() {
            const fields = ['category', 'country', 'visa_type', 'passport'];
            if (fields.every(id => document.getElementById(id).value.trim() !== '')) {
                goToStep(3);
            } else {
                alert('Please fill all fields in Step 2.');
            }
        }
    </script>
</x-guest-layout>
