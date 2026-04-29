<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 600px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        a { color: #0066cc; text-decoration: none; }
        .error { color: #f44336; }
    </style>
</head>
<body>
    <h1>Edit Buku</h1>
    
    @if($errors->any())
        <div style="background-color: #ffebee; color: #c62828; padding: 10px; margin: 10px 0; border: 1px solid #ef5350;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('books.update', $book->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Buku *</label>
            <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
            @error('title')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Tahun Terbit *</label>
            <input type="number" name="year" value="{{ old('year', $book->year) }}" min="1900" max="2099" required>
            @error('year')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Kategori *</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Penerbit *</label>
            <select name="publisher_id" required>
                <option value="">-- Pilih Penerbit --</option>
                @foreach($publishers as $publisher)
                    <option value="{{ $publisher->id }}" {{ old('publisher_id', $book->publisher_id) == $publisher->id ? 'selected' : '' }}>
                        {{ $publisher->name }}
                    </option>
                @endforeach
            </select>
            @error('publisher_id')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Penulis *</label>
            <select name="author_id" required>
                <option value="">-- Pilih Penulis --</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
            @error('author_id')<span class="error">{{ $message }}</span>@enderror
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('books.index') }}" style="margin-left: 10px;">Kembali</a>
    </form>
</body>
</html>
