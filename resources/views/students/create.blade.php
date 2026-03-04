@extends('layouts.app')

@section('title', 'Tambah Student')

@section('content')
<div class="container" style="padding-top: 120px; min-height: 100vh;">
    <div style="max-width: 600px; margin: 0 auto;">
        <h2 style="font-family: var(--font-heading); color: var(--gold); font-size: 2rem; margin-bottom: 2rem; text-align: center;">
            TAMBAH STUDENT
        </h2>

        @if(session('success'))
            <div style="background: rgba(197, 160, 89, 0.2); border: 1px solid var(--gold); padding: 1rem; margin-bottom: 1.5rem; color: var(--gold);">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(255, 0, 0, 0.2); border: 1px solid red; padding: 1rem; margin-bottom: 1.5rem;">
                <ul style="margin: 0; padding-left: 1.5rem; color: #ff9999;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border); padding: 2rem;">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">NAMA</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">HOUSE</label>
                <select name="house" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
                    <option value="">Pilih House</option>
                    <option value="Gryffindor" {{ old('house') == 'Gryffindor' ? 'selected' : '' }}>Gryffindor</option>
                    <option value="Ravenclaw" {{ old('house') == 'Ravenclaw' ? 'selected' : '' }}>Ravenclaw</option>
                    <option value="Slytherin" {{ old('house') == 'Slytherin' ? 'selected' : '' }}>Slytherin</option>
                    <option value="Hufflepuff" {{ old('house') == 'Hufflepuff' ? 'selected' : '' }}>Hufflepuff</option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">ROLE</label>
                <input type="text" name="role" value="{{ old('role') }}" placeholder="contoh: System Architect" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">QUOTE</label>
                <textarea name="quote" rows="3" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif); resize: vertical;">{{ old('quote') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">STAT LABEL</label>
                    <input type="text" name="stat_label" value="{{ old('stat_label', 'Power') }}" placeholder="Power" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
                </div>
                <div>
                    <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">STAT VALUE</label>
                    <input type="text" name="stat_value" value="{{ old('stat_value') }}" placeholder="98.5" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">CORE SKILL</label>
                <input type="text" name="core_skill" value="{{ old('core_skill') }}" placeholder="contoh: PHP, CSS, JS" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; color: var(--gold); font-family: var(--font-sans); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 0.5rem;">FOTO</label>
                <input type="file" name="photo" accept="image/*" required style="width: 100%; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); padding: 0.75rem; font-family: var(--font-serif);">
                <small style="color: var(--text-secondary); display: block; margin-top: 0.5rem;">Format: JPG, PNG, GIF. Max 2MB.</small>
            </div>

            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('home') }}" class="hall-enter-btn" style="flex: 1; text-align: center; text-decoration: none; padding: 1rem;">BATAL</a>
                <button type="submit" class="hall-enter-btn" style="flex: 1; background: var(--gold); color: #000; padding: 1rem; cursor: pointer; border: none;">SIMPAN</button>
            </div>
        </form>
    </div>
</div>
@endsection
