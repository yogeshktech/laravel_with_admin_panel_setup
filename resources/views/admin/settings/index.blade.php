@extends('admin.layouts.layout')

@section('title', 'Settings')

@section('content')
    <style>
        .text-danger {
            font-size: initial;
            line-height: 36px;
        }

        .alert {
            font-size: initial;
        }
    </style>

    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Settings</div>
                    </li>
                </ul>
            </div>

            {{-- ================= Profile Form ================= --}}
            <div class="wg-box mb-27">
                <h5 class="text-uppercase mb-0">Profile Information</h5>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.settings.profile') }}" method="POST"
                    class="form-new-product form-style-1" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Profile Image --}}
                    <fieldset>
                        <div class="body-title">Profile Image</div>
                        <div class="upload-image flex-grow">
                            <div class="item" id="imgpreview"
                                style="{{ $user->image ? 'display:block' : 'display:none' }}">
                                <img src="{{ $user->image ? asset('storage/' . $user->image) : '' }}" class="effect8"
                                    alt="Profile Image"
                                    style="width:100px; height:100px; object-fit:cover; border-radius:50%;">
                            </div>
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">Select profile image
                                        <span class="tf-color">click to browse</span>
                                    </span>
                                    <input type="file" id="myFile" name="image" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">Name <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Full Name" name="name"
                            value="{{ old('name', $user->name) }}" required>
                    </fieldset>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">Email Address <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="email" placeholder="Email Address" name="email"
                            value="{{ old('email', $user->email) }}" required>
                    </fieldset>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">Mobile Number</div>
                        <input class="flex-grow" type="text" placeholder="Mobile Number" name="phone"
                            value="{{ old('phone', $user->phone) }}">
                    </fieldset>
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">Address</div>
                        <textarea class="flex-grow" name="address" rows="3" placeholder="Address">{{ old('address', $user->address) }}</textarea>
                    </fieldset>
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <div class="bot">
                        <div></div>
                        <button type="submit" class="tf-button w208">Save Profile</button>
                    </div>
                </form>
            </div>

            {{-- ================= Password Form ================= --}}
            <div class="wg-box">
                <h5 class="text-uppercase mb-0">Password Change</h5>

                @if (session('password_success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('password_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.settings.password') }}" method="POST"
                    class="form-new-product form-style-1">

                    @csrf
                    @method('PUT')

                    <fieldset class="name">
                        <div class="body-title">Old password <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="password" placeholder="Old password" name="old_password"
                            required>
                    </fieldset>
                    @error('old_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">New password <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="password" placeholder="New password (min 8 characters)"
                            name="new_password" required>
                    </fieldset>
                    @error('new_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title">Confirm new password <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="password" placeholder="Confirm new password"
                            name="new_password_confirmation" required>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button type="submit" class="tf-button w208">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image preview
            const fileInput = document.getElementById('myFile');
            const preview = document.querySelector('#imgpreview img');
            const previewBox = document.getElementById('imgpreview');

            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    previewBox.style.display = 'block';
                }
            });
        });
    </script>
@endsection
