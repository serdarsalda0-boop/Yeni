@extends('layout')
@section('title', 'Soru Sor')
@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;">Yeni Soru Sor</h1>
    <form action="{{ route('questions.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Soru Başlığı *</label>
            <input type="text" id="title" name="title" placeholder="Sorunuzun özet başlığını giriniz..." value="{{ old('title') }}" required>
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" required>
                <option value="">Kategori Seçiniz</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="content">Soru Detayları *</label>
            <textarea id="content" name="content" rows="10" placeholder="Sorunuzu detaylı şekilde açıklayınız..." required>{{ old('content') }}</textarea>
            @error('content')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="btn-group">
            <button type="submit">Soruyu Yayınla</button>
            <a href="{{ route('questions.index') }}" class="button" style="display: inline-block; padding: 0.75rem 1.5rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 4px;">İptal</a>
        </div>
    </form>
</div>
<div class="card" style="max-width: 800px; margin: 2rem auto; background: #f8f9fa;">
    <h3>💡 İpuçları</h3>
    <ul style="margin-left: 1rem; margin-top: 1rem;">
        <li>Açık ve anlaşılır bir başlık kullanınız</li>
        <li>Sorunuzu mümkün olduğunca detaylı açıklayınız</li>
        <li>Neleri denediğinizi ve ne sonuç aldığınızı yazınız</li>
        <li>İlgili kategoriye dikkat ediniz</li>
        <li>Sorunuz ne kadar detaylı olursa, o kadar iyi cevaplar alırsınız</li>
    </ul>
</div>
@endsection