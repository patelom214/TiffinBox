@extends('layouts.app')
@section('title','Add Meal')
@section('page-title','Add New Meal')
@section('content')
<div style="max-width:680px;margin:0 auto">
<div class="card">
    <form action="{{ route('admin.meals.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Meal Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Dal Chawal" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Price (₹) *</label>
                <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" value="{{ old('price') }}" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Short description of the meal...">{{ old('description') }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Meal Image</label>
            <div style="border:2px dashed var(--border);border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:all .2s" id="dropZone">
                <i class="fas fa-cloud-upload-alt" style="font-size:28px;color:var(--primary);margin-bottom:10px;display:block"></i>
                <p style="color:var(--muted);margin-bottom:8px">Drag and drop image or click to browse</p>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" style="display:none">
                <small style="color:var(--muted)">PNG, JPG up to 5MB</small>
                <div id="previewContainer" style="margin-top:16px;display:none">
                    <img id="preview" style="max-width:200px;max-height:150px;border-radius:8px">
                </div>
            </div>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select name="category" class="form-control" required>
                    <option value="breakfast" {{ old('category')=='breakfast'?'selected':'' }}>🥐 Breakfast</option>
                    <option value="lunch" {{ old('category')=='lunch'?'selected':'' }}>🍛 Lunch</option>
                    <option value="dinner" {{ old('category')=='dinner'?'selected':'' }}>🍱 Dinner</option>
                    <option value="snack" {{ old('category')=='snack'?'selected':'' }}>🍟 Snack</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Type</label>
                <select name="type" class="form-control" required>
                    <option value="veg" selected>🥦 Vegetarian Only</option>
                </select>
                <div style="font-size:11px;color:var(--success);margin-top:6px"><i class="fas fa-leaf"></i> Pure Veg Service</div>
            </div>
            <div class="form-group">
                <label class="form-label">Calories (kcal)</label>
                <input type="number" name="calories" class="form-control" placeholder="e.g. 450" value="{{ old('calories') }}">
            </div>
        </div>
        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" name="is_active" id="is_active" checked>
                <label for="is_active">Mark as Active (visible to users)</label>
            </div>
        </div>
        <div style="display:flex;gap:12px;margin-top:8px">
            <a href="{{ route('admin.meals') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <button type="submit" class="btn btn-primary ms-auto"><i class="fas fa-save"></i> Save Meal</button>
        </div>
    </form>
</div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const preview = document.getElementById('preview');

    dropZone.addEventListener('click', () => imageInput.click());

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(event => {
        dropZone.addEventListener(event, e => e.preventDefault());
    });

    dropZone.addEventListener('drop', e => {
        const files = e.dataTransfer.files;
        if (files.length) {
            imageInput.files = files;
            showPreview(files[0]);
        }
    });

    imageInput.addEventListener('change', e => {
        if (e.target.files.length) showPreview(e.target.files[0]);
    });

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection
