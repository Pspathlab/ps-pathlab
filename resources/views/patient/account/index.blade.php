@extends('patient.layouts.app')
@section('title', 'Account')
@section('content')
<style>
    body { background:#f5f7fb; }
    .sidebar {
        width: 260px;
        background: #fff;
        border-right: 1px solid #eee;
    }
    .sidebar a, .logout-btn {
        color: #444;
        padding: 12px 20px;
        display: block;
        text-decoration: none;
        background: transparent;
        border: none;
        width: 100%;
        text-align: left;
        font-size: 16px;
    }
    .sidebar a:hover, .sidebar a.active, .logout-btn:hover {
        background: #0B75B8; /* Match header primary color */
        color: #ffffff !important; /* White text */
        font-weight: 600;
        border-radius: 4px;
    }
    .card-soft {
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }
    .profile-section {
        display: flex;
        gap: 30px;
    }
        @media(max-width: 768px) {
            .profile-section {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
                display: flex;
    overflow: auto;
            }
            .sidebar a {
                white-space: nowrap;
            }
            .logout-btn{
            display: none;
        }

</style>

<div class="container py-5">
<div class="profile-section ">
    <div class="sidebar p-3">

        <a class="sidebar-link" data-target="profile"><i class="fa fa-user me-2"></i> My Profile</a>
        <a class="sidebar-link" data-target="address"><i class="fa fa-map-marker-alt me-2"></i> Address Book</a>
        <a class="sidebar-link" data-target="bookings"><i class="fa fa-calendar-check me-2"></i> My Bookings</a>
        <a class="sidebar-link" data-target="reports"><i class="fa fa-file-medical me-2"></i> My Reports</a>
        <a class="sidebar-link" data-target="prescription"><i class="fa fa-upload me-2"></i> Prescriptions </a>
        <a class="sidebar-link" data-target="tracking"><i class="fa fa-truck-medical me-2"></i> Booking Tracking</a>
        <hr>
        <form method="POST" action="{{ route('patient.logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>

<div class="flex-fill p-4">
    <div id="profile" class="tab-section d-none">

    <div class="card-soft p-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">My Profile</h5>
            <button class="btn btn-outline-primary btn-sm" id="addFamilyBtn">
                + Add Family Member
            </button>

        </div>

        {{-- FAMILY MEMBERS --}}
      
        <div class="mb-4" id="family-member-card-section">

            <div class="row g-3" id="familyMemberCards">
                @foreach($familyPatients as $member)
                    <div class="col-md-4">
                        <div class="card-soft p-3 h-100 border-danger
                            {{ $member->id == $patient->id ? 'border-danger' : '' }}">

                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-1">
                                    {{ $member->title }} {{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}
                                </h6>

                                @if($member->id == $patient->id)
                                    <span class="badge bg-danger">You</span>
                                @endif
                            </div>

                            <p class="mb-1 small text-muted">
                                UHID: {{ $member->uhid }}
                            </p>

                            <p class="mb-1 small">
                                {{ ucfirst($member->gender) }},
                                {{ \Carbon\Carbon::parse($member->dob)->age }} yrs
                            </p>

                            <p class="mb-2 small text-muted">
                                Mobile: {{ $member->mobile }}
                            </p>

                           <!--  <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary edit-member-btn" data-member='@json($member)'>
                                    Edit Profile
                                </button>
                            </div> -->
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <div id="edit-member-section" class="card-soft p-4 mt-4 d-none">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Edit Family Member</h5>
                <button type="button" class="btn btn-sm btn-light text-primary" id="cancelEdit">
                    ✕ Cancel
                </button>
            </div>

            <form method="POST" id="editMemberForm">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label small">UHID</label>
                        <input class="form-control" id="edit_uhid" readonly>
                        <small class="text-muted">This is a read-only field.</small>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Title</label>
                        <select name="title" id="edit_title" class="form-select">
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

                    <div class="col-md-3">
                        <label class="form-label small">First Name</label>
                        <input name="first_name" id="edit_first_name" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small">Middle Name</label>
                        <input name="middle_name" id="edit_middle_name" class="form-control">
                    </div>
                </div>
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label small">Last Name</label>
                        <input name="last_name" id="edit_last_name" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Age Input Type</label>
                        <select id="edit_age_input_method" class="form-select">
                            <option value="dob" selected>Date of Birth</option>
                            <option value="age">Age</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">DOB</label>
                        <input type="date" name="dob" id="edit_dob" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Gender</label>
                        <select name="gender" id="edit_gender" class="form-select">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label small">Age</label>
                        <input type="number" id="edit_age" class="form-control" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Age Unit</label>
                        <select id="edit_age_unit" class="form-select" disabled>
                            <option value="Years" selected>Years</option>
                            <option value="Months">Months</option>
                            <option value="Days">Days</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Mobile</label>
                        <input class="form-control" id="edit_mobile" readonly>
                        <small class="text-muted">This is a read-only field.</small>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Email</label>
                        <input name="email" id="edit_email" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Alternate Mobile</label>
                        <input type="tel" name="alternate_mobile" id="edit_alternate_mobile" class="form-control" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="10 digit mobile number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                    </div>
                </div>

                <button class="btn btn-primary mt-4 px-4">Update Profile</button>
            </form>
        </div>

        <div id="add-member-section" class="card-soft p-4 mt-4 d-none">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Add Family Member</h5>
                <button type="button" class="btn btn-sm btn-light text-primary" id="cancelAdd">
                    ✕ Cancel
                </button>
            </div>

            <form id="addFamilyForm">
                @csrf

                <div class="row g-3" id="familyMemberGrid">

                    <div class="col-md-2">
                        <label class="form-label small">Title</label>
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

                    <div class="col-md-3">
                        <label class="form-label small">First Name</label>
                        <input name="first_name" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Middle Name</label>
                        <input name="middle_name" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Last Name</label>
                        <input name="last_name" class="form-control" required>
                    </div>
                </div>
                 <div class="row g-3">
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
                            <select name="gender" id="add_gender" class="form-select" required>
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <input type="hidden" name="gender" id="hidden_gender">
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Alternate Mobile</label>
                            <input type="text" name="alternate_mobile" maxlength="10" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="row g-3">
                        <div class="col-md-3 mb-3">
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
                        </div>


                        <div class="col-md-3 mb-3">
                            <label class="form-label required">State</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label required">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">PIN Code</label>
                            <input type="text" name="pin_code" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea name="full_address" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary mt-4 px-4">
                        Save Family Member
                    </button>
            </form>
        </div>

    </div>
    </div>

   <div id="address" class="tab-section d-none">
    <div class="card-soft p-4 mb-4">


        <div class="d-flex justify-content-between mb-3">
            
            <h5 class="fw-bold">Address Book</h5>
           
                <div class="mb-3">
                     <button class="btn btn-outline-primary btn-sm mb-3" onclick="showAddAddressForm()">
                + Add Address
            </button>
                <select class="form-select"
                        onchange="switchPatient(this.value)">
                    @foreach($familyPatients as $member)
                        <option value="{{ $member->id }}"
                            {{ $member->id == $patient->id ? 'selected' : '' }}>
                            {{ $member->first_name }} {{ $member->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

         <div id="addAddressForm" class="card-soft p-4 mt-3 d-none">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Add New Address</h6>
                <button class="btn btn-sm btn-light text-primary" onclick="hideAddAddressForm()">✕</button>
            </div>

            <input type="hidden" id="address_patient_id" value="{{ $patient->id }}">

            <div class="mb-2">
                <input type="text" id="address_tag" class="form-control" placeholder="Tag (Home / Office)">
            </div>

            <div class="mb-2">
                <textarea id="full_address" class="form-control" placeholder="Full Address"></textarea>
            </div>

            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" id="city" class="form-control" placeholder="City">
                </div>
                <div class="col-md-6">
                    <input type="text" id="pin_code" class="form-control" placeholder="PIN Code">
                </div>
            </div>

            <div class="mt-3 text-end">
                <button class="btn btn-light me-2" onclick="hideAddAddressForm()">Cancel</button>
                <button class="btn btn-primary" onclick="saveAddress()">Save Address</button>
            </div>
        </div>


        <div class="address-list" id="addressList" data-patient-id="{{ $patient->id }}">
            {{-- PRIMARY ADDRESS --}}
            @if($primaryAddress['full_address'])
                <div class="border p-3 rounded mb-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>
                            <i class="fa fa-star text-warning me-1"></i>
                            Home Address
                        </strong>
                        <span class="badge bg-danger">PRIMARY</span>
                    </div>

                    <p class="mb-1 mt-2">
                        {{ $primaryAddress['full_address'] }},
                        {{ $primaryAddress['city'] }},
                        {{ $primaryAddress['state'] }},
                        {{ $primaryAddress['country'] }}
                        @if($primaryAddress['pin_code'])
                            - {{ $primaryAddress['pin_code'] }}
                        @endif
                    </p>
                </div>
            @endif

            {{-- OTHER ADDRESSES --}}
            @forelse($addresses as $address)
                <div class="border p-3 rounded mb-2">
                    <strong>{{ $address->tag ?? 'Address' }}</strong>

                    <p class="mb-2 mt-1">
                        {{ $address->full_address }},
                        {{ $address->city }},
                        {{ $address->state }},
                        {{ $address->country }}
                        @if($address->pin_code)
                            - {{ $address->pin_code }}
                        @endif
                    </p>
                </div>
            @empty
                <p class="text-muted">No additional addresses saved.</p>
            @endforelse

        </div>
    </div>
</div>

    <div id="bookings" class="tab-section d-none">
    <div class="card-soft p-4 mb-4">

        <h5 class="fw-bold mb-3">My Bookings</h5>
        <div class="d-flex justify-content-end mb-3">
            <select class="form-select w-auto" id="patientFilter">
                @foreach($familyPatients as $p)
                    <option value="{{ $p->id }}"
                        {{ $p->id == $patient->id ? 'selected' : '' }}>
                        {{ $p->first_name }} {{ $p->last_name }}
                    </option>
                @endforeach
            </select>

        </div>

        {{-- TABS --}}
        <ul class="nav nav-pills mb-4" id="bookingTabs">
            <li class="nav-item">
                <button class="nav-link active" data-tab="upcoming">
                    Upcoming Bookings
                </button>
            </li>
            <li class="nav-item ms-2">
                <button class="nav-link" data-tab="past">
                    Past Bookings
                </button>
            </li>
        </ul>

        {{-- UPCOMING --}}
        <div id="upcoming" class="booking-tab">
            @foreach($upcomingBookings as $booking)
                @include('patient.account.booking-card', [
                    'booking' => $booking,
                    'isPast'  => false
                ])
            @endforeach

        </div>

        {{-- PAST --}}
        <div id="past" class="booking-tab d-none">
           @foreach($pastBookings as $booking)
                @include('patient.account.booking-card', [
                    'booking' => $booking,
                    'isPast'  => true
                ])
            @endforeach

        </div>

    </div>
</div>

 <div id="reports" class="tab-section d-none">
    <div class="card-soft p-4 mb-4">
       <div class="container py-5">
        <h4 class="mb-3">📄 My Reports</h4>

     <form id="reportForm">
    @csrf

<div class="row g-2 mb-3">
    <div class="col-12 col-lg-4">
        <select name="patient_id" class="form-control h-100" id="patientSelect" required>
            <option value="all">All Family Members</option>
            @foreach($familyPatients as $member)
                <option value="{{ $member->id }}"
                    {{ $member->id == $patient->id ? 'selected' : '' }}>
                    {{ $member->first_name }} {{ $member->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div class="col-12 col-lg-4">
        <select name="date_filter" class="form-control h-100" id="reportDateFilter">
            <option value="">All Dates</option>
            <option value="previous_date">Previous Date (Yesterday)</option>
            <option value="last_week">One Week Ago</option>
            <option value="last_month">One Month Ago</option>
            <option value="custom">Custom Date</option>
        </select>
    </div>

    <div class="col-12 col-lg-4 d-none" id="customDateWrap">
        <div class="d-flex flex-column flex-sm-row gap-2 h-100">
            <input type="date" name="from_date" id="reportFromDate" class="form-control h-100" placeholder="From">
            <input type="date" name="to_date" id="reportToDate" class="form-control h-100" placeholder="To">
        </div>
    </div>
</div>
</form>

<div id="reportResult" class="mt-4"></div>



        @if(session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-warning mt-3">{{ session('info') }}</div>
        @endif
    </div>

    </div>
</div>

    <div id="prescription" class="tab-section d-none">
    <div class="card-soft p-4 mb-4">

        <!-- HEADER ROW -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Prescription Management</h5>
         </div>

        @if($documents->isEmpty())
            <p class="text-muted">No Prescriptions uploaded.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Prescription Name</th>
                            <th>Uploaded On</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $index => $doc)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $doc->name }}</td>
                                <td>
                                    {{ $doc->created_at
                                        ->timezone('Asia/Kolkata')
                                        ->format('d M Y, h:i A') }}
                                </td>
                                <td>
                                    <a href="{{ route('patient-documents.view', $doc->id) }}"
                                       class="btn btn-sm btn-primary" target="_blank">
                                        View
                                    </a>
                                    <a href="{{ route('patient-documents.view', $doc->id) }}"
                                       download
                                       class="btn btn-sm btn-secondary ms-1">
                                        Download
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>

   <div id="tracking" class="tab-section d-none">
    <div class="card-soft p-4">
        <h5 class="fw-bold mb-3">Booking Tracking</h5>

        <form id="bookingStatusForm" action="javascript:void(0)">
            @csrf
            <div class="input-group">
                <input type="text"
                       name="order_id"
                       class="form-control"
                       placeholder="Enter bill number only numeric no alphabets. Ex : 123456"
                       required>

                <button class="btn btn-primary" type="submit">
                    Search
                </button>
            </div>
        </form>

        <!-- Result will appear here -->
        <div id="bookingStatusResult" class="mt-4"></div>
    </div>
</div>


</div>
</div>
</div>
    <script>
/* ===========================
   SIDEBAR TAB SWITCHING
=========================== */
document.querySelectorAll('.sidebar-link').forEach(link => {
    link.addEventListener('click', function () {

        document.querySelectorAll('.sidebar-link')
            .forEach(l => l.classList.remove('active'));

        document.querySelectorAll('.tab-section')
            .forEach(section => section.classList.add('d-none'));

        this.classList.add('active');

        const target = this.dataset.target;
        document.getElementById(target).classList.remove('d-none');
    });
});

/* ===========================
   EDIT FAMILY MEMBER (DELEGATED)
=========================== */
document.addEventListener('click', function (e) {

    if (!e.target.classList.contains('edit-member-btn')) return;
    const member = JSON.parse(e.target.dataset.member);

    const editSection = document.getElementById('edit-member-section');
    editSection.classList.remove('d-none');
    editSection.scrollIntoView({ behavior: 'smooth' });

    const form = document.getElementById('editMemberForm');
    form.action = `/patient/family/${member.id}`;

    document.getElementById('edit_uhid').value = member.uhid;
    function normalizeTitle(dbTitle) {
    if (!dbTitle) return '';

    const map = {
        'mr': 'Mr.',
        'mr.': 'Mr.',

        'mrs': 'Mrs.',
        'mrs.': 'Mrs.',

        'miss': 'Miss',

        'ms': 'Ms.',
        'ms.': 'Ms.',

        'master': 'Master',
        'master of': 'Master of',

        'baby': 'Baby',
        'baby of': 'Baby of',

        'dr': 'Dr.',
        'dr.': 'Dr.',

        'non': 'Non'
    };

    return map[dbTitle.trim().toLowerCase()] || '';
}
document.getElementById('edit_title').value =
    normalizeTitle(member.title);

    document.getElementById('edit_first_name').value = member.first_name;
    document.getElementById('edit_middle_name').value = member.middle_name ?? '';
    document.getElementById('edit_last_name').value = member.last_name;
    document.getElementById('edit_dob').value = member.dob;
    document.getElementById('edit_age_input_method').value = 'dob';
    syncEditAgeAndDob();
    document.getElementById('edit_gender').value = member.gender;
    document.getElementById('edit_mobile').value = member.mobile;
    document.getElementById('edit_alternate_mobile').value = member.alternate_mobile ?? '';
    document.getElementById('edit_email').value = member.email ?? '';
});

/* ===========================
   CANCEL EDIT
=========================== */
document.getElementById('cancelEdit').addEventListener('click', () => {
    document.getElementById('edit-member-section').classList.add('d-none');
});

/* ===========================
   ADD FAMILY MEMBER (AJAX)
=========================== */
document.getElementById('addFamilyForm').addEventListener('submit', function(e) {
    e.preventDefault();

    fetch("{{ route('patient.family.ajax') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
            "Accept": "application/json"
        },
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // FULL PAGE REFRESH
            window.location.reload();
        } else {
            alert(data.message);
        }
    });

});

/* ===========================
   SHOW ADD MEMBER FORM
=========================== */
document.getElementById('addFamilyBtn').addEventListener('click', () => {
    document.getElementById('edit-member-section').classList.add('d-none');

    const addSection = document.getElementById('add-member-section');
    addSection.classList.remove('d-none');
    addSection.scrollIntoView({ behavior: 'smooth' });
});

/* ===========================
   CANCEL ADD
=========================== */
document.getElementById('cancelAdd').addEventListener('click', () => {
    document.getElementById('add-member-section').classList.add('d-none');
});


function syncAddAgeAndDob() {
    const method = document.getElementById("age_input_method").value;
    const dobInput = document.getElementById("dob");
    const ageInput = document.getElementById("age");
    const ageUnitSelect = document.getElementById("age_unit");

    if (method === "dob") {
        dobInput.readOnly = false;
        dobInput.disabled = false;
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
        
        ageInput.readOnly = false;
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

function syncEditAgeAndDob() {
    const method = document.getElementById("edit_age_input_method").value;
    const dobInput = document.getElementById("edit_dob");
    const ageInput = document.getElementById("edit_age");
    const ageUnitSelect = document.getElementById("edit_age_unit");

    if (method === "dob") {
        dobInput.readOnly = false;
        dobInput.disabled = false;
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
        
        ageInput.readOnly = false;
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

document.getElementById("age_input_method").addEventListener("change", syncAddAgeAndDob);
document.getElementById("dob").addEventListener("change", syncAddAgeAndDob);
document.getElementById("age").addEventListener("input", syncAddAgeAndDob);
document.getElementById("age_unit").addEventListener("change", syncAddAgeAndDob);

document.getElementById("edit_age_input_method").addEventListener("change", syncEditAgeAndDob);
document.getElementById("edit_dob").addEventListener("change", syncEditAgeAndDob);
document.getElementById("edit_age").addEventListener("input", syncEditAgeAndDob);
document.getElementById("edit_age_unit").addEventListener("change", syncEditAgeAndDob);

// Initialize add form defaults
syncAddAgeAndDob();

const titleToGender = {
    'Mr.': 'male',
    'Master': 'male',
    'Master of': 'male',

    'Mrs.': 'female',
    'Miss': 'female',
    'Ms.': 'female',
    'Baby': 'female',
    'Baby of': 'female',

    'Dr.': '',
    'Non': ''
};

document.getElementById("title").addEventListener("change", function () {

    const genderSelect = document.getElementById("add_gender");
    const selectedTitle = this.value;

    const gender = titleToGender[selectedTitle] || '';

    genderSelect.value = gender;

    // lock gender if auto-detected
    const hiddenGender = document.getElementById("hidden_gender");

    genderSelect.value = gender;
    hiddenGender.value = gender;

    if (gender === 'male' || gender === 'female') {
        genderSelect.setAttribute("disabled", true);
    } else {
        genderSelect.removeAttribute("disabled");
    }

});
document.getElementById("add_gender").addEventListener("change", function () {
    document.getElementById("hidden_gender").value = this.value;
});



if (window.jQuery && $.fn.select2) {
    $(document).ready(function() {
        $('.country-select').select2({
            placeholder: "Select Country",
            allowClear: true
        });
    });
}

function filterBookings() {
    const selectedPatient =
        document.getElementById('patientFilter').value;

    document.querySelectorAll('.booking-card').forEach(card => {
        const cardPatient = card.dataset.patientId;

        if (selectedPatient === 'all' || cardPatient === selectedPatient) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

/* Change filter */
document.getElementById('patientFilter')
    .addEventListener('change', filterBookings);

/* 🔥 APPLY DEFAULT FILTER ON PAGE LOAD */
document.addEventListener('DOMContentLoaded', function () {
    filterBookings();
});


document.querySelectorAll('#bookingTabs .nav-link').forEach(btn => {
    btn.addEventListener('click', function () {

        document.querySelectorAll('#bookingTabs .nav-link')
            .forEach(b => b.classList.remove('active'));

        document.querySelectorAll('.booking-tab')
            .forEach(tab => tab.classList.add('d-none'));

        this.classList.add('active');
        document.getElementById(this.dataset.tab).classList.remove('d-none');
    });
});

function showAddAddressForm() {
    document.getElementById('addressList').classList.add('d-none');
    document.getElementById('addAddressForm').classList.remove('d-none');
}

function hideAddAddressForm() {
    document.getElementById('addressList').classList.remove('d-none');
    document.getElementById('addAddressForm').classList.add('d-none');
}


function saveAddress() {

    const addressList = document.getElementById('addressList');
    const patientId = addressList?.dataset.patientId;

    if (!patientId) {
        alert('Patient not selected');
        return;
    }

    fetch("{{ route('addresses.store.ajax') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            patient_id: patientId,
            tag: document.getElementById('address_tag').value,
            full_address: document.getElementById('full_address').value,
            city: document.getElementById('city').value,
            pin_code: document.getElementById('pin_code').value
        })
    })
    .then(async res => {
        const data = await res.json();

        if (!res.ok) {
            throw data;
        }
        return data;
    })
    .then(data => {
    if (data.success === true) {

        // 1️⃣ Reset form
        document.getElementById('address_tag').value = '';
        document.getElementById('full_address').value = '';
        document.getElementById('city').value = '';
        document.getElementById('pin_code').value = '';

        // 2️⃣ Hide form & show list
        hideAddAddressForm();

        // 3️⃣ Redirect (short delay so UI updates)
        setTimeout(() => {
    window.location.href =
        window.location.pathname +
        '?patient_id=' + patientId +
        '&new_address=' + data.address_id +
        '#address';
}, 300);


    } else {
        alert(data.message || 'Failed to save address');
    }
})

    .catch(err => {
        console.error('SAVE ADDRESS ERROR:', err);
        alert(
            err.message ||
            err.error ||
            'Validation failed. Please fill all required fields.'
        );
    });
}



function activateTabFromHash() {
    const hash = window.location.hash.replace('#', '') || 'profile';

    // reset sidebar
    document.querySelectorAll('.sidebar-link')
        .forEach(l => l.classList.remove('active'));

    // hide all tabs
    document.querySelectorAll('.tab-section')
        .forEach(t => t.classList.add('d-none'));

    // activate correct tab
    const activeLink = document.querySelector(`[data-target="${hash}"]`);
    const activeTab  = document.getElementById(hash);

    if (activeLink && activeTab) {
        activeLink.classList.add('active');
        activeTab.classList.remove('d-none');
    }
}

document.addEventListener('DOMContentLoaded', activateTabFromHash);
window.addEventListener('hashchange', activateTabFromHash);



document.getElementById('patientFilter').addEventListener('change', function () {
    const selectedPatient = this.value;

    document.querySelectorAll('.booking-card').forEach(card => {
        const cardPatient = card.dataset.patientId;

        if (selectedPatient === 'all' || cardPatient === selectedPatient) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});


document.getElementById('reportForm').addEventListener('submit', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('patient.account.check') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('reportResult').innerHTML = data.html;
        } else {
            document.getElementById('reportResult').innerHTML =
                `<div class="alert alert-warning">${data.message}</div>`;
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {

    // Delegated listener for booking search
    document.addEventListener('submit', function (e) {
        if (e.target && e.target.id === 'bookingStatusForm') {
            e.preventDefault();

            const form = e.target;
            const resultBox = document.getElementById('bookingStatusResult');
            if (!resultBox) return;

            resultBox.innerHTML = '<div class="text-muted">Checking status...</div>';

            fetch("{{ route('patient.booking.status') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(form)
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    resultBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    return;
                }

                // Inject the table HTML returned from controller
                resultBox.innerHTML = data.html;

                // Optional: scroll to result
                resultBox.scrollIntoView({ behavior: 'smooth' });
            })
            .catch(err => {
                console.error(err);
                resultBox.innerHTML = '<div class="alert alert-danger">Something went wrong</div>';
            });
        }
    });

});


function switchPatient(patientId) {
    const url = new URL(window.location.href);
    url.searchParams.set('patient_id', patientId);
    url.hash = 'address';
    window.location.href = url.toString();
}

function loadReports() {
    const form = document.getElementById('reportForm');
    if (!form) return;

    const formData = new FormData(form);

    fetch("{{ route('patient.account.check') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        document.getElementById('reportResult').innerHTML =
            res.success
                ? res.html
                : `<div class="alert alert-info">${res.message}</div>`;
    });
}

/* Reload when patient changes */
document.getElementById('patientSelect')
    .addEventListener('change', loadReports);

/* Reload when Reports tab is clicked */
document.querySelectorAll('[data-bs-target="#reports"]').forEach(btn => {
    btn.addEventListener('shown.bs.tab', loadReports);
});

document.getElementById('reportDateFilter').addEventListener('change', function() {
    const customWrap = document.getElementById('customDateWrap');
    if (this.value === 'custom') {
        customWrap.classList.remove('d-none');
    } else {
        customWrap.classList.add('d-none');
        loadReports();
    }
});

document.getElementById('reportFromDate').addEventListener('change', loadReports);
document.getElementById('reportToDate').addEventListener('change', loadReports);

/* 🔥 LOAD BY DEFAULT (NO CONDITIONS) */
document.addEventListener('DOMContentLoaded', function () {
    loadReports();
});

</script>


@endsection
