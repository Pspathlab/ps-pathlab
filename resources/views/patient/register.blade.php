@extends('patient.layouts.app')

@section('title', 'Registration')

@section('style')
    <link rel="stylesheet" href="{{ asset('css/registration.css') }}?v=2.0">
@endsection

@section('content')
<div class="registration-page">
    <div class="register-card">
        <h3 class="text-center mb-4">Add Your Details to Signup</h3>
<p class="text-muted mb-3" style="font-size: 13px;">
    <span class="text-danger">*</span> Fields marked with an asterisk are required.
</p>

        <form method="POST" action="{{ route('patient.register.store') }}">
            @csrf

            <!-- Name Section -->
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label required">Title</label>
                    <select name="title" id="title" class="form-select" required>
                        <option value="">Select</option>

                        <!-- Male -->
                        <option value="Mr.">Mr.</option>
                        <option value="Master">Master</option>
                        <option value="Master of">Master of</option>

                        <!-- Female -->
                        <option value="Mrs.">Mrs.</option>
                        <option value="Miss">Miss</option>
                        <option value="Ms.">Ms.</option>
                        <option value="Baby">Baby</option>
                        <option value="Baby of">Baby of</option>

                        <!-- Unknown -->
                        <option value="Dr.">Dr.</option>
                        <option value="Non">Non</option>
                    </select>

                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label required">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label required">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>

            <!-- DOB + Age + Gender -->
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label required">Age Input Type</label>
                    <select id="age_input_method" class="form-select">
                        <option value="dob" selected>Date of Birth</option>
                        <option value="age">Age</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label required">Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="form-control" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label required">Age</label>
                    <input type="number" id="age" name="age" class="form-control" required readonly>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label required">Age Unit</label>
                    <select id="age_unit" class="form-select" disabled>
                        <option value="Years" selected>Years</option>
                        <option value="Months">Months</option>
                        <option value="Days">Days</option>
                    </select>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label required">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>

            <!-- Contact -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label required">Mobile</label>
                    <input type="text" name="mobile"   value="{{ old('mobile') }}"  maxlength="10" class="form-control" required>

                    @error('mobile')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Alternate Mobile</label>
                    <input type="text" name="alternate_mobile" maxlength="10" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="row">
                <!-- <div class="col-md-3 mb-3">
                    <label class="form-label required">Country</label>
                    <select name="country" class="form-control country-select" required>
                        <option value="">Select Country</option>
                        <option value="Afghanistan">Afghanistan</option>
                        <option value="Albania">Albania</option>
                        <option value="Algeria">Algeria</option>
                        <option value="Andorra">Andorra</option>
                        <option value="Angola">Angola</option>
                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                        <option value="Argentina">Argentina</option>
                        <option value="Armenia">Armenia</option>
                        <option value="Australia">Australia</option>
                        <option value="Austria">Austria</option>
                        <option value="Azerbaijan">Azerbaijan</option>
                        <option value="Bahamas">Bahamas</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Bangladesh">Bangladesh</option>
                        <option value="Barbados">Barbados</option>
                        <option value="Belarus">Belarus</option>
                        <option value="Belgium">Belgium</option>
                        <option value="Belize">Belize</option>
                        <option value="Benin">Benin</option>
                        <option value="Bhutan">Bhutan</option>
                        <option value="Bolivia">Bolivia</option>
                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                        <option value="Botswana">Botswana</option>
                        <option value="Brazil">Brazil</option>
                        <option value="Brunei">Brunei</option>
                        <option value="Bulgaria">Bulgaria</option>
                        <option value="Burkina Faso">Burkina Faso</option>
                        <option value="Burundi">Burundi</option>
                        <option value="Cabo Verde">Cabo Verde</option>
                        <option value="Cambodia">Cambodia</option>
                        <option value="Cameroon">Cameroon</option>
                        <option value="Canada">Canada</option>
                        <option value="Central African Republic">Central African Republic</option>
                        <option value="Chad">Chad</option>
                        <option value="Chile">Chile</option>
                        <option value="China">China</option>
                        <option value="Colombia">Colombia</option>
                        <option value="Comoros">Comoros</option>
                        <option value="Congo (Congo-Brazzaville)">Congo (Congo-Brazzaville)</option>
                        <option value="Costa Rica">Costa Rica</option>
                        <option value="Croatia">Croatia</option>
                        <option value="Cuba">Cuba</option>
                        <option value="Cyprus">Cyprus</option>
                        <option value="Czech Republic">Czech Republic</option>
                        <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                        <option value="Denmark">Denmark</option>
                        <option value="Djibouti">Djibouti</option>
                        <option value="Dominica">Dominica</option>
                        <option value="Dominican Republic">Dominican Republic</option>
                        <option value="Ecuador">Ecuador</option>
                        <option value="Egypt">Egypt</option>
                        <option value="El Salvador">El Salvador</option>
                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                        <option value="Eritrea">Eritrea</option>
                        <option value="Estonia">Estonia</option>
                        <option value="Eswatini">Eswatini</option>
                        <option value="Ethiopia">Ethiopia</option>
                        <option value="Fiji">Fiji</option>
                        <option value="Finland">Finland</option>
                        <option value="France">France</option>
                        <option value="Gabon">Gabon</option>
                        <option value="Gambia">Gambia</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Germany">Germany</option>
                        <option value="Ghana">Ghana</option>
                        <option value="Greece">Greece</option>
                        <option value="Grenada">Grenada</option>
                        <option value="Guatemala">Guatemala</option>
                        <option value="Guinea">Guinea</option>
                        <option value="Guinea-Bissau">Guinea-Bissau</option>
                        <option value="Guyana">Guyana</option>
                        <option value="Haiti">Haiti</option>
                        <option value="Honduras">Honduras</option>
                        <option value="Hungary">Hungary</option>
                        <option value="Iceland">Iceland</option>
                        <option value="India">India</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="Iran">Iran</option>
                        <option value="Iraq">Iraq</option>
                        <option value="Ireland">Ireland</option>
                        <option value="Israel">Israel</option>
                        <option value="Italy">Italy</option>
                        <option value="Jamaica">Jamaica</option>
                        <option value="Japan">Japan</option>
                        <option value="Jordan">Jordan</option>
                        <option value="Kazakhstan">Kazakhstan</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Kiribati">Kiribati</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                        <option value="Laos">Laos</option>
                        <option value="Latvia">Latvia</option>
                        <option value="Lebanon">Lebanon</option>
                        <option value="Lesotho">Lesotho</option>
                        <option value="Liberia">Liberia</option>
                        <option value="Libya">Libya</option>
                        <option value="Liechtenstein">Liechtenstein</option>
                        <option value="Lithuania">Lithuania</option>
                        <option value="Luxembourg">Luxembourg</option>
                        <option value="Madagascar">Madagascar</option>
                        <option value="Malawi">Malawi</option>
                        <option value="Malaysia">Malaysia</option>
                        <option value="Maldives">Maldives</option>
                        <option value="Mali">Mali</option>
                        <option value="Malta">Malta</option>
                        <option value="Marshall Islands">Marshall Islands</option>
                        <option value="Mauritania">Mauritania</option>
                        <option value="Mauritius">Mauritius</option>
                        <option value="Mexico">Mexico</option>
                        <option value="Micronesia">Micronesia</option>
                        <option value="Moldova">Moldova</option>
                        <option value="Monaco">Monaco</option>
                        <option value="Mongolia">Mongolia</option>
                        <option value="Montenegro">Montenegro</option>
                        <option value="Morocco">Morocco</option>
                        <option value="Mozambique">Mozambique</option>
                        <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                        <option value="Namibia">Namibia</option>
                        <option value="Nauru">Nauru</option>
                        <option value="Nepal">Nepal</option>
                        <option value="Netherlands">Netherlands</option>
                        <option value="New Zealand">New Zealand</option>
                        <option value="Nicaragua">Nicaragua</option>
                        <option value="Niger">Niger</option>
                        <option value="Nigeria">Nigeria</option>
                        <option value="North Korea">North Korea</option>
                        <option value="North Macedonia">North Macedonia</option>
                        <option value="Norway">Norway</option>
                        <option value="Oman">Oman</option>
                        <option value="Pakistan">Pakistan</option>
                        <option value="Palau">Palau</option>
                        <option value="Palestine">Palestine</option>
                        <option value="Panama">Panama</option>
                        <option value="Papua New Guinea">Papua New Guinea</option>
                        <option value="Paraguay">Paraguay</option>
                        <option value="Peru">Peru</option>
                        <option value="Philippines">Philippines</option>
                        <option value="Poland">Poland</option>
                        <option value="Portugal">Portugal</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Romania">Romania</option>
                        <option value="Russia">Russia</option>
                        <option value="Rwanda">Rwanda</option>
                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                        <option value="Saint Lucia">Saint Lucia</option>
                        <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                        <option value="Samoa">Samoa</option>
                        <option value="San Marino">San Marino</option>
                        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="Senegal">Senegal</option>
                        <option value="Serbia">Serbia</option>
                        <option value="Seychelles">Seychelles</option>
                        <option value="Sierra Leone">Sierra Leone</option>
                        <option value="Singapore">Singapore</option>
                        <option value="Slovakia">Slovakia</option>
                        <option value="Slovenia">Slovenia</option>
                        <option value="Solomon Islands">Solomon Islands</option>
                        <option value="Somalia">Somalia</option>
                        <option value="South Africa">South Africa</option>
                        <option value="South Korea">South Korea</option>
                        <option value="South Sudan">South Sudan</option>
                        <option value="Spain">Spain</option>
                        <option value="Sri Lanka">Sri Lanka</option>
                        <option value="Sudan">Sudan</option>
                        <option value="Suriname">Suriname</option>
                        <option value="Sweden">Sweden</option>
                        <option value="Switzerland">Switzerland</option>
                        <option value="Syria">Syria</option>
                        <option value="Taiwan">Taiwan</option>
                        <option value="Tajikistan">Tajikistan</option>
                        <option value="Tanzania">Tanzania</option>
                        <option value="Thailand">Thailand</option>
                        <option value="Timor-Leste">Timor-Leste</option>
                        <option value="Togo">Togo</option>
                        <option value="Tonga">Tonga</option>
                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                        <option value="Tunisia">Tunisia</option>
                        <option value="Turkey">Turkey</option>
                        <option value="Turkmenistan">Turkmenistan</option>
                        <option value="Tuvalu">Tuvalu</option>
                        <option value="Uganda">Uganda</option>
                        <option value="Ukraine">Ukraine</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="United States">United States</option>
                        <option value="Uruguay">Uruguay</option>
                        <option value="Uzbekistan">Uzbekistan</option>
                        <option value="Vanuatu">Vanuatu</option>
                        <option value="Vatican City">Vatican City</option>
                        <option value="Venezuela">Venezuela</option>
                        <option value="Vietnam">Vietnam</option>
                        <option value="Yemen">Yemen</option>
                        <option value="Zambia">Zambia</option>
                        <option value="Zimbabwe">Zimbabwe</option>
                    </select>
                </div> -->


                <!-- <div class="col-md-3 mb-3">
                    <label class="form-label required">State</label>
                    <input type="text" name="state" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label required">City</label>
                    <input type="text" name="city" class="form-control" required>
                </div> -->

                <div class="col-md-3 mb-3">
                    <label class="form-label">PIN Code</label>
                    <input type="text" name="pin_code" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Full Address</label>
                <textarea name="full_address" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>

        </form>
    </div>

</div>

@endsection

@section('scripts')
<script>
function syncAgeAndDob() {
    const method = document.getElementById("age_input_method").value;
    const dobInput = document.getElementById("dob");
    const ageInput = document.getElementById("age");
    const ageUnitSelect = document.getElementById("age_unit");

    if (method === "dob") {
        dobInput.readOnly = false;
        dobInput.disabled = false;
        dobInput.required = true;
        dobInput.style.pointerEvents = "auto";
        
        ageInput.readOnly = true;
        ageUnitSelect.disabled = true;
        
        const dobVal = dobInput.value;
        if (dobVal) {
            const parts = dobVal.split('-').map(Number);
            if (parts.length === 3) {
                const dob = new Date(parts[0], parts[1] - 1, parts[2]);
                const today = new Date();
                let years = today.getFullYear() - dob.getFullYear();
                let months = today.getMonth() - dob.getMonth();
                let days = today.getDate() - dob.getDate();
                
                if (days < 0) {
                    months--;
                    const prevMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                    days += prevMonth.getDate();
                }
                if (months < 0) {
                    years--;
                    months += 12;
                }
                
                if (years > 0) {
                    ageInput.value = years;
                    ageUnitSelect.value = "Years";
                } else if (months > 0) {
                    ageInput.value = months;
                    ageUnitSelect.value = "Months";
                } else {
                    ageInput.value = days >= 0 ? days : 0;
                    ageUnitSelect.value = "Days";
                }
            }
        } else {
            ageInput.value = '';
        }
    } else {
        dobInput.readOnly = true;
        dobInput.style.pointerEvents = "none";
        dobInput.required = true;
        
        ageInput.readOnly = false;
        ageInput.required = true;
        ageUnitSelect.disabled = false;
        
        const ageVal = parseInt(ageInput.value);
        const unit = ageUnitSelect.value;
        if (!isNaN(ageVal) && ageVal >= 0) {
            const today = new Date();
            if (unit === "Years") {
                today.setFullYear(today.getFullYear() - ageVal);
            } else if (unit === "Months") {
                today.setMonth(today.getMonth() - ageVal);
            } else if (unit === "Days") {
                today.setDate(today.getDate() - ageVal);
            }
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            dobInput.value = `${yyyy}-${mm}-${dd}`;
        } else {
            dobInput.value = '';
        }
    }
}

document.getElementById("age_input_method").addEventListener("change", syncAgeAndDob);
document.getElementById("dob").addEventListener("change", syncAgeAndDob);
document.getElementById("age").addEventListener("input", syncAgeAndDob);
document.getElementById("age_unit").addEventListener("change", syncAgeAndDob);

// Run initially to set the state
syncAgeAndDob();

const titleToGender = {
    'Mr.': 'Male',
    'Master': 'Male',
    'Master of': 'Male',

    'Mrs.': 'Female',
    'Miss': 'Female',
    'Ms.': 'Female',
    'Baby': 'Female',
    'Baby of': 'Female',

    'Dr.': '',
    'Non': ''
};

document.getElementById("title").addEventListener("change", function () {
    const genderSelect = document.querySelector("select[name='gender']");
    const selectedTitle = this.value;

    const gender = titleToGender[selectedTitle] ?? '';

    genderSelect.value = gender; // auto-fill gender

    // If gender is known → disable selection
    if (gender === 'Male' || gender === 'Female') {
        genderSelect.setAttribute("readonly", true);
    } else {
        genderSelect.removeAttribute("readonly");
    }
});


$(document).ready(function() {
    $('.country-select').select2({
        placeholder: "Select Country",
        allowClear: true
    });
});
</script>
@endsection
