@extends('layouts.app')

{{-- Main content section for displaying students list --}}
@section('content')

{{-- Page Header --}}
<div style="margin-bottom: 2.5rem;">
    <h1 style="font-size: 2rem; font-weight: 700; margin: 0 0 0.5rem 0; color: #1a1a1a;">Student Management System</h1>
    <p style="margin: 0; color: #8b5a3c; font-size: 1rem;">Manage your student records efficiently</p>
</div>

{{-- Add New Student Section --}}
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body" style="padding: 2rem;">
        <h5 style="font-size: 1.1rem; font-weight: 600; color: #1a1a1a; margin: 0 0 0.5rem 0;">Add New Student</h5>
        <p style="color: #8b5a3c; font-size: 0.95rem; margin: 0 0 1.5rem 0;">Enter student details below. All fields are required.</p>
        
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                {{-- Name --}}
                <div>
                    <label for="name" style="display: block; font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 0.9rem;">Name</label>
                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Enter full name"
                           pattern="[a-zA-Z,.'\-]+"
                           title="Name can only contain letters, commas, hyphens, periods, and apostrophes"
                           oninput="this.value = this.value.replace(/[^a-zA-Z,.'\-]/g, '')"
                           style="border: 1px solid #e8e4df; background-color: #f3efeb; border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.95rem; color: #1a1a1a;">
                    @error('name')
                        <div style="color: #dc3545; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" style="display: block; font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 0.9rem;">Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="student@example.com"
                           style="border: 1px solid #e8e4df; background-color: #f3efeb; border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.95rem; color: #1a1a1a;">
                    @error('email')
                        <div style="color: #dc3545; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Age --}}
                <div>
                    <label for="age" style="display: block; font-weight: 500; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 0.9rem;">Age</label>
                    <input type="number"
                           name="age"
                           id="age"
                           class="form-control @error('age') is-invalid @enderror"
                           value="{{ old('age') }}"
                           min="5" max="70"
                           placeholder="Enter age"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           style="border: 1px solid #e8e4df; background-color: #f3efeb; border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.95rem; color: #1a1a1a;">
                    @error('age')
                        <div style="color: #dc3545; font-size: 0.85rem; margin-top: 0.25rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="font-weight: 500; padding: 0.5rem 1.2rem; font-size: 0.95rem;">✚ Add Student</button>
        </form>
    </div>
</div>

{{-- Registered Students Section --}}
<div class="card">
    <div class="card-body" style="padding: 2rem;">
        <h5 style="font-size: 1.1rem; font-weight: 600; color: #1a1a1a; margin: 0 0 0.5rem 0;">Registered Students</h5>
        <p style="color: #8b5a3c; font-size: 0.95rem; margin: 0 0 1.5rem 0;">A complete list of all students in the system ({{ count($students) }} total)</p>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #f3efeb 0%, #ede9e4 100%); border-bottom: 2px solid #e8e4df;">
                        <th style="font-weight: 600; color: #1a1a1a; padding: 1rem; text-align: left; font-size: 0.9rem;">Name</th>
                        <th style="font-weight: 600; color: #1a1a1a; padding: 1rem; text-align: left; font-size: 0.9rem;">Email</th>
                        <th style="font-weight: 600; color: #1a1a1a; padding: 1rem; text-align: left; font-size: 0.9rem;">Age</th>
                        <th style="font-weight: 600; color: #1a1a1a; padding: 1rem; text-align: center; font-size: 0.9rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr style="border-bottom: 1px solid #e8e4df; transition: background-color 0.2s ease;" onmouseover="this.style.backgroundColor='#f3efeb'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 1rem; color: #1a1a1a; font-weight: 500; font-size: 0.95rem;">{{ $student->name }}</td>
                        <td style="padding: 1rem; color: #6c757d; font-size: 0.95rem;">{{ $student->email }}</td>
                        <td style="padding: 1rem; color: #1a1a1a; font-size: 0.95rem;">{{ $student->age }}</td>
                        <td style="padding: 1rem; text-align: center;">
                            <form action="{{ route('students.destroy', $student->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete {{ $student->name }}?');"
                                  style="margin: 0; display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #f3efeb; border: 1px solid #e8e4df; cursor: pointer; color: #6c757d; font-size: 1.1rem; transition: all 0.2s ease; padding: 0.4rem 0.6rem; border-radius: 0.375rem; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;" title="Delete student" onmouseover="this.style.backgroundColor='#e8e4df'; this.style.color='#dc3545';" onmouseout="this.style.backgroundColor='#f3efeb'; this.style.color='#6c757d';">🗑</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 3rem 1rem; text-align: center; color: #6c757d; font-size: 0.95rem;">No students found. Add one to get started!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection