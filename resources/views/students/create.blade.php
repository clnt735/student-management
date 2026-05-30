@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #f3efeb 0%, #ede9e4 100%); border-bottom: 1px solid #e8e4df; padding: 1.5rem;">
                <h5 style="margin: 0; font-size: 1.25rem; font-weight: 600; color: #1a1a1a;">Add New Student</h5>
            </div>
            <div class="card-body" style="padding: 2rem;">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-4">
                        <label for="name" class="form-label" style="font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem;">Full Name</label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Juan dela Cruz"
                               pattern="[a-zA-Z,.'\-]+"
                               title="Name can only contain letters, commas, hyphens, periods, and apostrophes"
                               oninput="this.value = this.value.replace(/[^a-zA-Z,.'\-]/g, '')"
                               style="border: 1px solid #e8e4df; background-color: #f3efeb; color: #1a1a1a;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="form-label" style="font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem;">Email Address</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="e.g. juan@email.com"
                               style="border: 1px solid #e8e4df; background-color: #f3efeb; color: #1a1a1a;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Age --}}
                    <div class="mb-4">
                        <label for="age" class="form-label" style="font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem;">Age</label>
                        <input type="number"
                               name="age"
                               id="age"
                               class="form-control @error('age') is-invalid @enderror"
                               value="{{ old('age') }}"
                               min="5" max="70"
                               placeholder="e.g. 20"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               style="border: 1px solid #e8e4df; background-color: #f3efeb; color: #1a1a1a;">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2" style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="font-weight: 500; padding: 0.5rem 1.5rem;">Save Student</button>
                        <a href="{{ route('students.index') }}" class="btn" style="background: #6c757d; color: white; font-weight: 500; padding: 0.5rem 1.5rem; border: none; text-decoration: none; box-shadow: 0 2px 4px rgba(108, 117, 125, 0.15); transition: all 0.2s ease;" onmouseover="this.style.boxShadow='0 4px 8px rgba(108, 117, 125, 0.25)'; this.style.transform='translateY(-1px)';" onmouseout="this.style.boxShadow='0 2px 4px rgba(108, 117, 125, 0.15)'; this.style.transform='translateY(0)';">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection