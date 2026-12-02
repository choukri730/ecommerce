<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
</head>
<body>
    <h1>Modifier le produit : {{ $product->name }}</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Nom :</label><br>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </p>

        <p>
            <label>Description :</label><br>
            <textarea name="description" rows="4" cols="40">{{ old('description', $product->description) }}</textarea>
        </p>

        <p>
            <label>Prix (MAD) :</label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
        </p>

        <p>
            <label>ID de la Catégorie :</label><br>
            <input type="number" name="category_id" value="{{ old('category_id', $product->category_id) }}" required>
        </p>

        <button type="submit">Mettre à jour le produit</button>
    </form>

    <br>
    <a href="{{ route('products.index') }}">⬅ Annuler et retourner à la liste</a>
</body>
</html>