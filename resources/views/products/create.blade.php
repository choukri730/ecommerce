<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
</head>
<body>
    <h1>Ajouter un produit</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label for="name">Nom du produit :</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="description">Description :</label><br>
        <textarea id="description" name="description" rows="4" cols="40">{{ old('description') }}</textarea>
        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="price">Prix (MAD) :</label>
        <input type="number" id="price" name="price" step="0.01" value="{{ old('price') }}">
        @error('price')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="category_id">Catégorie :</label>
        <select id="category_id" name="category_id">
            <option value="">-- Choisir une catégorie --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Ajouter</button>
    </form>
</body>
</html>